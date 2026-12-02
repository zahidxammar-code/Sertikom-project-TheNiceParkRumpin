<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SchoolPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:3000'],
            'price_per_student' => ['required', 'integer', 'min:1000', 'max:100000000'],
            'min_students' => ['required', 'integer', 'min:1', 'max:1000'],
            'facilities' => ['required', 'string', 'max:3000'],
            'terms' => ['nullable', 'string', 'max:3000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama paket sekolah wajib diisi.',
            'description.required' => 'Deskripsi paket wajib diisi.',
            'price_per_student.required' => 'Harga per peserta wajib diisi.',
            'price_per_student.min' => 'Harga per peserta minimal Rp 1.000.',
            'min_students.required' => 'Minimal peserta wajib diisi.',
            'min_students.min' => 'Minimal peserta paling sedikit 1.',
            'facilities.required' => 'Daftar fasilitas wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
