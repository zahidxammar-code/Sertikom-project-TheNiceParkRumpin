<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TicketRequest extends FormRequest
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
            'price' => ['required', 'integer', 'min:1000', 'max:100000000'],
            'max_tickets' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'terms' => ['nullable', 'string', 'max:3000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama tiket wajib diisi.',
            'description.required' => 'Deskripsi tiket wajib diisi.',
            'price.required' => 'Harga tiket wajib diisi.',
            'price.integer' => 'Harga tiket harus berupa angka.',
            'price.min' => 'Harga tiket minimal Rp 1.000.',
            'max_tickets.required' => 'Maksimal tiket wajib diisi.',
            'max_tickets.integer' => 'Maksimal tiket harus berupa angka bulat.',
            'max_tickets.min' => 'Maksimal tiket minimal 1.',
            'max_tickets.max' => 'Maksimal tiket tidak boleh lebih dari 2.147.483.647.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
