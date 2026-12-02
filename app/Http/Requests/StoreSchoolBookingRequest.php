<?php

namespace App\Http\Requests;

use App\Models\SchoolPackage;
use Illuminate\Foundation\Http\FormRequest;

class StoreSchoolBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCustomer() ?? false;
    }

    public function rules(): array
    {
        /** @var SchoolPackage|null $package */
        $package = $this->route('schoolPackage');
        $minStudents = $package?->min_students ?? 1;

        return [
            'school_name' => ['required', 'string', 'max:150'],
            'pic_name' => ['required', 'string', 'max:120'],
            'pic_email' => ['required', 'email', 'max:150'],
            'pic_phone' => ['required', 'string', 'min:8', 'max:25'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'quantity' => ['required', 'integer', "min:{$minStudents}", 'max:2000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        /** @var SchoolPackage|null $package */
        $package = $this->route('schoolPackage');
        $minStudents = $package?->min_students ?? 1;

        return [
            'school_name.required' => 'Nama sekolah wajib diisi.',
            'pic_name.required' => 'Nama penanggung jawab wajib diisi.',
            'pic_email.required' => 'Email penanggung jawab wajib diisi.',
            'pic_email.email' => 'Format email tidak valid.',
            'pic_phone.required' => 'Nomor telepon wajib diisi.',
            'pic_phone.min' => 'Nomor telepon minimal 8 digit.',
            'visit_date.required' => 'Tanggal kunjungan wajib dipilih.',
            'visit_date.after_or_equal' => 'Tanggal kunjungan minimal hari ini.',
            'quantity.required' => 'Jumlah peserta wajib diisi.',
            'quantity.integer' => 'Jumlah peserta harus berupa angka bulat.',
            'quantity.min' => "Jumlah peserta minimal {$minStudents} siswa untuk paket ini.",
            'quantity.max' => 'Jumlah peserta maksimal 2000 siswa.',
        ];
    }
}
