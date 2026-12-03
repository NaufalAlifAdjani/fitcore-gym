/**
 * Client-side profile photo validation, canvas compression, and upload limit check
 * to prevent HTTP 413 (Content Too Large) and UPLOAD_ERR_INI_SIZE errors.
 */
export default function avatarUploader(config = {}) {
    return {
        photoName: null,
        photoPreview: null,
        errorMessage: '',
        statusMessage: '',
        isCompressing: false,
        maxBytes: Number(config.maxBytes) || 2 * 1024 * 1024,
        maxLabel: config.maxLabel || '2 MB',
        maxRawBytes: 25 * 1024 * 1024,

        formatBytes(bytes) {
            if (bytes >= 1024 * 1024) {
                return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
            }
            return `${Math.max(1, Math.round(bytes / 1024))} KB`;
        },

        isSupportedImage(file) {
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            if (file.type && allowedTypes.includes(file.type.toLowerCase())) {
                return true;
            }
            return /\.(jpe?g|png|webp)$/i.test(file.name || '');
        },

        clearFile(inputEl) {
            this.photoName = null;
            this.photoPreview = null;
            this.statusMessage = '';
            if (inputEl) {
                inputEl.value = '';
            }
        },

        async handleFileChange(event) {
            const inputEl = event.target;
            const file = inputEl?.files?.[0];
            this.errorMessage = '';
            this.statusMessage = '';

            if (!file) {
                this.clearFile(inputEl);
                return;
            }

            if (!this.isSupportedImage(file)) {
                this.clearFile(inputEl);
                this.errorMessage = 'Format foto tidak didukung. Gunakan JPG, JPEG, PNG, atau WEBP.';
                return;
            }

            if (file.size > this.maxRawBytes) {
                this.clearFile(inputEl);
                this.errorMessage = `Ukuran foto terlalu besar (${this.formatBytes(file.size)}). Maksimal ukuran file mentah adalah 25 MB.`;
                return;
            }

            this.isCompressing = true;

            try {
                const targetBytes = Math.min(Math.floor(this.maxBytes * 0.85), 1024 * 1024);
                const processedFile = await this.compressImageFile(file, targetBytes);

                if (processedFile.size > this.maxBytes) {
                    this.clearFile(inputEl);
                    this.errorMessage = `Ukuran foto (${this.formatBytes(processedFile.size)}) melebihi batas upload server (${this.maxLabel}). Silakan pilih foto lain.`;
                    return;
                }

                // Assign the compressed File back onto the file input via DataTransfer
                if (typeof DataTransfer !== 'undefined') {
                    const dt = new DataTransfer();
                    dt.items.add(processedFile);
                    inputEl.files = dt.files;
                }

                this.photoName = processedFile.name;
                this.photoPreview = await this.readAsDataUrl(processedFile);

                if (processedFile.size < file.size) {
                    this.statusMessage = `Foto dikompres: ${this.formatBytes(file.size)} → ${this.formatBytes(processedFile.size)} (batas server ${this.maxLabel}).`;
                } else {
                    this.statusMessage = `Ukuran foto: ${this.formatBytes(processedFile.size)} (batas server ${this.maxLabel}).`;
                }
            } catch (err) {
                console.warn('Image compression fallback:', err);

                if (file.size > this.maxBytes) {
                    this.clearFile(inputEl);
                    this.errorMessage = `Gagal mengompres foto dan ukuran file (${this.formatBytes(file.size)}) melebihi batas server (${this.maxLabel}).`;
                    return;
                }

                this.photoName = file.name;
                this.photoPreview = await this.readAsDataUrl(file);
                this.statusMessage = `Ukuran foto: ${this.formatBytes(file.size)} (batas server ${this.maxLabel}).`;
            } finally {
                this.isCompressing = false;
            }
        },

        validateBeforeSubmit(event, inputEl) {
            if (this.isCompressing) {
                event.preventDefault();
                this.errorMessage = 'Foto masih sedang dikompres, mohon tunggu sebentar.';
                return false;
            }

            const file = inputEl?.files?.[0];
            if (file && file.size > this.maxBytes) {
                event.preventDefault();
                this.errorMessage = `Ukuran foto (${this.formatBytes(file.size)}) melebihi batas upload server (${this.maxLabel}).`;
                return false;
            }

            return true;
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

            const baseName = (file.name || 'avatar').replace(/\.[^.]+$/, '') || 'avatar';
            const dimensionSteps = [960, 720, 540];
            const qualitySteps = [0.82, 0.7, 0.55, 0.42];

            // Detect WebP support; fall back to JPEG when needed
            const probeCanvas = document.createElement('canvas');
            const supportsWebp = probeCanvas.toDataURL('image/webp').startsWith('data:image/webp');
            const mimeType = supportsWebp ? 'image/webp' : 'image/jpeg';
            const ext = supportsWebp ? 'webp' : 'jpg';

            let bestBlob = null;

            for (const maxDim of dimensionSteps) {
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
