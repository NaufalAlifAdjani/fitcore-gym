/**
 * Shared client-side image validation, canvas compression, popup warning, and
 * fetch submission handling for all image uploads (profile photos & payment proofs)
 * to prevent HTTP 413 (Request Entity Too Large) errors.
 */
export default function imageUploader(config = {}) {
    const serverMaxBytes = Number(config.maxBytes) || 2 * 1024 * 1024;
    // Keep uploads safely under Nginx's default 1 MB client_max_body_size (1,048,576 bytes)
    // while still respecting smaller PHP ini limits when configured.
    const safeUploadBytes = Math.min(serverMaxBytes, 850 * 1024);
    const fieldName = config.fieldName || 'avatar';
    const requireFile = Boolean(config.requireFile);
    const subjectLabel = config.subjectLabel || 'foto';
    const titlePrefix = config.titlePrefix || 'Foto Profil';
    const dimensionSteps = Array.isArray(config.dimensionSteps) && config.dimensionSteps.length > 0
        ? config.dimensionSteps
        : [960, 720, 540, 400, 320];

    return {
        fieldName,
        requireFile,
        subjectLabel,
        titlePrefix,
        dimensionSteps,
        photoName: null,
        photoPreview: null,
        existingAvatarUrl: config.existingAvatarUrl || null,
        previewObjectUrl: null,
        previewModalOpen: false,
        compressedFile: null,
        errorMessage: '',
        statusMessage: '',
        isCompressing: false,
        isSubmitting: false,
        maxBytes: serverMaxBytes,
        safeUploadBytes,
        maxLabel: config.maxLabel || '2 MB',
        maxRawBytes: Number(config.maxRawBytes) || 25 * 1024 * 1024,

        formatBytes(bytes) {
            if (bytes >= 1024 * 1024) {
                return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
            }

            return `${Math.max(1, Math.round(bytes / 1024))} KB`;
        },

        showPopup(title, message) {
            this.errorMessage = message;
            window.dispatchEvent(new CustomEvent('upload-error', {
                detail: { title, message },
            }));
        },

        isSupportedImage(file) {
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            if (file.type && allowedTypes.includes(file.type.toLowerCase())) {
                return true;
            }

            return /\.(jpe?g|png|webp)$/i.test(file.name || '');
        },

        clearFile(inputEl) {
            if (this.previewObjectUrl) {
                URL.revokeObjectURL(this.previewObjectUrl);
                this.previewObjectUrl = null;
            }
            this.photoName = null;
            this.photoPreview = null;
            this.previewModalOpen = false;
            this.compressedFile = null;
            this.statusMessage = '';
            if (inputEl) {
                inputEl.value = '';
            }
        },

        get previewModalSrc() {
            return this.photoPreview || this.existingAvatarUrl;
        },

        openPreviewModal() {
            if (this.previewModalSrc) {
                this.previewModalOpen = true;
            }
        },

        closePreviewModal() {
            this.previewModalOpen = false;
        },

        removeFile(inputEl) {
            this.clearFile(inputEl || this.$refs?.fileInput);
        },

        async handleFileChange(event) {
            const inputEl = event.target;
            const file = inputEl?.files?.[0];
            this.errorMessage = '';
            this.statusMessage = '';
            this.compressedFile = null;

            if (!file) {
                this.clearFile(inputEl);
                return;
            }

            if (!this.isSupportedImage(file)) {
                this.clearFile(inputEl);
                this.showPopup(
                    `Format ${this.titlePrefix} Tidak Didukung`,
                    `Format ${this.subjectLabel} tidak didukung. Gunakan gambar berformat JPG, JPEG, PNG, atau WEBP.`
                );
                return;
            }

            if (file.size > this.maxRawBytes) {
                this.clearFile(inputEl);
                this.showPopup(
                    `Ukuran ${this.titlePrefix} Terlalu Besar`,
                    `Ukuran ${this.subjectLabel} (${this.formatBytes(file.size)}) terlalu besar. Maksimal ukuran file mentah yang dapat diproses adalah ${this.formatBytes(this.maxRawBytes)}.`
                );
                return;
            }

            // Show immediate preview while image compression runs
            if (this.previewObjectUrl) {
                URL.revokeObjectURL(this.previewObjectUrl);
                this.previewObjectUrl = null;
            }
            if (typeof URL !== 'undefined' && typeof URL.createObjectURL === 'function') {
                this.previewObjectUrl = URL.createObjectURL(file);
                this.photoPreview = this.previewObjectUrl;
            }
            this.photoName = file.name;
            this.isCompressing = true;

            try {
                const targetBytes = Math.min(Math.floor(this.safeUploadBytes * 0.72), 600 * 1024);
                const processedFile = await this.compressImageFile(file, targetBytes);

                if (processedFile.size > this.safeUploadBytes) {
                    this.clearFile(inputEl);
                    this.showPopup(
                        `Ukuran ${this.titlePrefix} Terlalu Besar`,
                        `Ukuran ${this.subjectLabel} setelah dikompres (${this.formatBytes(processedFile.size)}) masih melebihi batas aman upload (${this.formatBytes(this.safeUploadBytes)}). Silakan pilih gambar dengan ukuran lebih kecil.`
                    );
                    return;
                }

                this.compressedFile = processedFile;

                // Assign the compressed File back onto the file input via DataTransfer when supported
                if (typeof DataTransfer !== 'undefined') {
                    try {
                        const dt = new DataTransfer();
                        dt.items.add(processedFile);
                        inputEl.files = dt.files;
                    } catch (dtErr) {
                        console.warn('DataTransfer assignment skipped:', dtErr);
                    }
                }

                this.photoName = processedFile.name;
                this.photoPreview = await this.readAsDataUrl(processedFile);
                if (this.previewObjectUrl) {
                    URL.revokeObjectURL(this.previewObjectUrl);
                    this.previewObjectUrl = null;
                }

                if (processedFile.size < file.size) {
                    this.statusMessage = `Gambar dikompres: ${this.formatBytes(file.size)} → ${this.formatBytes(processedFile.size)}.`;
                } else {
                    this.statusMessage = `Ukuran gambar: ${this.formatBytes(processedFile.size)}.`;
                }
            } catch (err) {
                console.warn('Image compression fallback:', err);

                if (file.size > this.safeUploadBytes) {
                    this.clearFile(inputEl);
                    this.showPopup(
                        `Ukuran ${this.titlePrefix} Terlalu Besar`,
                        `Gambar gagal dikompres dan ukurannya (${this.formatBytes(file.size)}) melebihi batas upload (${this.formatBytes(this.safeUploadBytes)}). Silakan pilih gambar lain yang lebih kecil.`
                    );
                    return;
                }

                this.compressedFile = file;
                this.photoName = file.name;
                this.photoPreview = await this.readAsDataUrl(file);
                this.statusMessage = `Ukuran gambar: ${this.formatBytes(file.size)}.`;
            } finally {
                this.isCompressing = false;
            }
        },

        validateBeforeSubmit(event, inputEl) {
            if (this.isCompressing) {
                event.preventDefault();
                this.showPopup(
                    'Proses Kompresi Berjalan',
                    'Gambar masih sedang dikompres, mohon tunggu sebentar sebelum mengirim.'
                );
                return false;
            }

            const file = this.compressedFile || inputEl?.files?.[0];

            if (this.requireFile && !file) {
                event.preventDefault();
                this.showPopup(
                    `${this.titlePrefix} Belum Dipilih`,
                    `Silakan pilih ${this.subjectLabel} terlebih dahulu sebelum melanjutkan.`
                );
                return false;
            }

            if (file && file.size > this.safeUploadBytes) {
                event.preventDefault();
                this.clearFile(inputEl);
                this.showPopup(
                    `Ukuran ${this.titlePrefix} Terlalu Besar`,
                    `Ukuran ${this.subjectLabel} (${this.formatBytes(file.size)}) melebihi batas aman server (${this.formatBytes(this.safeUploadBytes)}). Silakan pilih gambar dengan ukuran lebih kecil.`
                );
                return false;
            }

            return true;
        },

        async submitForm(event, inputEl) {
            if (!this.validateBeforeSubmit(event, inputEl)) {
                return false;
            }

            const fileToUpload = this.compressedFile || inputEl?.files?.[0];
            if (!fileToUpload) {
                return true;
            }

            event.preventDefault();

            if (this.isSubmitting) {
                return false;
            }

            const form = event.target;
            const formData = new FormData(form);
            formData.set(this.fieldName, fileToUpload, fileToUpload.name || 'image.webp');

            this.errorMessage = '';
            this.isSubmitting = true;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    credentials: 'same-origin',
                });

                if (response.status === 413) {
                    let message = `Ukuran ${this.subjectLabel} yang dikirim melebihi batas maksimal server. Silakan pilih gambar dengan ukuran lebih kecil.`;
                    try {
                        const data = await response.json();
                        if (data?.message) {
                            message = data.message;
                        }
                    } catch (_) {
                        // Reverse proxy / Nginx 413 returns HTML, keep fallback message
                    }

                    this.clearFile(inputEl);
                    this.showPopup(`Ukuran ${this.titlePrefix} Terlalu Besar`, message);
                    return false;
                }

                if (response.status === 422) {
                    let message = `Data atau ${this.subjectLabel} yang dimasukkan tidak valid.`;
                    try {
                        const data = await response.json();
                        const fieldError = data?.errors?.[this.fieldName]?.[0];
                        const firstError = fieldError
                            || Object.values(data?.errors || {}).flat()[0]
                            || data?.message;
                        if (firstError) {
                            message = firstError;
                        }
                        if (fieldError) {
                            this.clearFile(inputEl);
                        }
                    } catch (_) {}

                    this.showPopup(`Gagal Mengirim ${this.titlePrefix}`, message);
                    return false;
                }

                if (response.status === 419) {
                    this.showPopup(
                        'Sesi Halaman Kedaluwarsa',
                        'Sesi formulir Anda telah kedaluwarsa. Silakan muat ulang halaman lalu coba unggah gambar kembali.'
                    );
                    return false;
                }

                if (!response.ok) {
                    this.showPopup(
                        `Gagal Mengunggah ${this.titlePrefix}`,
                        'Terjadi kesalahan saat mengirim data ke server. Silakan coba lagi.'
                    );
                    return false;
                }

                const data = await response.json().catch(() => ({}));
                window.location.href = data?.redirect || window.location.href;
                return false;
            } catch (err) {
                console.error('Image upload error:', err);
                this.showPopup(
                    `Gagal Mengunggah ${this.titlePrefix}`,
                    'Koneksi terputus atau ukuran berkas ditolak oleh server. Silakan pilih gambar berukuran lebih kecil dan coba lagi.'
                );
                return false;
            } finally {
                this.isSubmitting = false;
            }
        },

        readAsDataUrl(blob) {
            return new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.onload = (e) => resolve(e.target.result);
                reader.onerror = () => reject(new Error('Failed to read file'));
                reader.readAsDataURL(blob);
            });
        },

        loadImageElement(dataUrl) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                img.onload = () => resolve(img);
                img.onerror = () => reject(new Error('Invalid image file'));
                img.src = dataUrl;
            });
        },

        canvasToBlob(canvas, mimeType, quality) {
            return new Promise((resolve) => {
                canvas.toBlob((blob) => resolve(blob), mimeType, quality);
            });
        },

        async compressImageFile(file, targetBytes) {
            const dataUrl = await this.readAsDataUrl(file);
            const img = await this.loadImageElement(dataUrl);

            const baseName = (file.name || 'image').replace(/\.[^.]+$/, '') || 'image';
            const qualitySteps = [0.82, 0.7, 0.55, 0.42, 0.3];

            // Detect WebP support; fall back to JPEG when needed
            const probeCanvas = document.createElement('canvas');
            const supportsWebp = probeCanvas.toDataURL('image/webp').startsWith('data:image/webp');
            const mimeType = supportsWebp ? 'image/webp' : 'image/jpeg';
            const ext = supportsWebp ? 'webp' : 'jpg';

            let bestBlob = null;

            for (const maxDim of this.dimensionSteps) {
                let width = img.naturalWidth || img.width;
                let height = img.naturalHeight || img.height;

                if (width > maxDim || height > maxDim) {
                    const ratio = Math.min(maxDim / width, maxDim / height);
                    width = Math.max(1, Math.round(width * ratio));
                    height = Math.max(1, Math.round(height * ratio));
                }

                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;

                const ctx = canvas.getContext('2d');
                if (!ctx) {
                    throw new Error('Canvas 2D context unavailable');
                }

                // Fill white background so transparent PNGs convert cleanly to JPEG
                if (mimeType === 'image/jpeg') {
                    ctx.fillStyle = '#FFFFFF';
                    ctx.fillRect(0, 0, width, height);
                }

                ctx.drawImage(img, 0, 0, width, height);

                for (const quality of qualitySteps) {
                    const blob = await this.canvasToBlob(canvas, mimeType, quality);
                    if (!blob) {
                        continue;
                    }

                    if (!bestBlob || blob.size < bestBlob.size) {
                        bestBlob = blob;
                    }

                    if (blob.size <= targetBytes) {
                        return new File([blob], `${baseName}.${ext}`, {
                            type: mimeType,
                            lastModified: Date.now(),
                        });
                    }
                }
            }

            if (bestBlob && bestBlob.size < file.size) {
                return new File([bestBlob], `${baseName}.${ext}`, {
                    type: mimeType,
                    lastModified: Date.now(),
                });
            }

            return file;
        },
    };
}
