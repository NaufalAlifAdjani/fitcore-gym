<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Services\ProfilePhotoService;
use App\Support\PhoneNumberHelper;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Siapkan input sebelum validasi agar nomor telepon tersimpan dalam format 628...
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('phone')) {
            $this->merge([
                'phone' => PhoneNumberHelper::normalize($this->input('phone')),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $limits = ProfilePhotoService::getUploadLimits();

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:'.$limits['effective_max_kb']],
            'phone' => ['nullable', 'string', 'max:25'],
            'address' => ['nullable', 'string', 'max:500'],
            'gender' => ['nullable', 'string', 'in:male,female,other'],
            'specialization' => ['nullable', 'string', 'max:100'],
            'experience' => ['nullable', 'integer', 'min:0', 'max:50'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        $limits = ProfilePhotoService::getUploadLimits();

        return [
            'avatar.image' => 'Berkas yang dipilih harus berupa gambar yang valid.',
            'avatar.mimes' => 'Format foto profil harus JPG, JPEG, PNG, atau WEBP.',
            'avatar.max' => "Ukuran foto profil maksimal adalah {$limits['effective_max_label']}.",
            'avatar.uploaded' => "Foto profil gagal diunggah karena melebihi batas maksimal server ({$limits['effective_max_label']}).",
            'experience.integer' => 'Pengalaman melatih harus berupa angka tahun.',
            'experience.min' => 'Pengalaman melatih tidak boleh kurang dari 0 tahun.',
            'experience.max' => 'Pengalaman melatih maksimal 50 tahun.',
        ];
    }
}
