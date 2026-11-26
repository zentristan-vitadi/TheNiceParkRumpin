<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSchoolRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $minDays = (int) config('park.school_min_days', 7);
        $maxDays = (int) config('park.max_booking_days', 90);

        $minDate = Carbon::today()->addDays($minDays)->format('Y-m-d');
        $maxDate = Carbon::today()->addDays($maxDays)->format('Y-m-d');

        return [
            'school_package_id' => ['required', 'exists:school_packages,id'],
            'school_name' => ['required', 'string', 'min:3', 'max:255'],
            'pic_name' => ['required', 'string', 'min:3', 'max:255'],
            'pic_phone' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'visit_date' => [
                'required',
                'date',
                "after_or_equal:{$minDate}",
                "before_or_equal:{$maxDate}",
            ],
            'letter_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'participant_file' => ['required', 'file', 'mimes:csv,txt,xlsx', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $minDays = (int) config('park.school_min_days', 7);
        $maxDays = (int) config('park.max_booking_days', 90);

        return [
            'school_package_id.required' => 'Pilih paket sekolah yang diinginkan.',
            'school_package_id.exists' => 'Paket sekolah yang dipilih tidak valid.',
            'school_name.required' => 'Nama sekolah wajib diisi.',
            'school_name.min' => 'Nama sekolah minimal 3 karakter.',
            'pic_name.required' => 'Nama penanggung jawab (PIC) wajib diisi.',
            'pic_phone.required' => 'Nomor WhatsApp / telepon PIC wajib diisi.',
            'pic_phone.regex' => 'Format nomor telepon tidak valid. Gunakan format Indonesia yang valid (contoh: 081234567890).',
            'visit_date.required' => 'Tanggal kunjungan wajib ditentukan.',
            'visit_date.after_or_equal' => "Pengajuan paket sekolah minimal dilakukan H-{$minDays} sebelum tanggal kunjungan.",
            'visit_date.before_or_equal' => "Tanggal kunjungan maksimal {$maxDays} hari ke depan.",
            'letter_file.required' => 'Surat permohonan resmi dari sekolah wajib diunggah.',
            'letter_file.mimes' => 'Surat pengajuan harus berformat PDF, JPG, JPEG, atau PNG.',
            'letter_file.max' => 'Ukuran file surat pengajuan maksimal 2 MB.',
            'participant_file.required' => 'File daftar peserta rombongan wajib diunggah.',
            'participant_file.mimes' => 'File daftar peserta harus berformat Excel (.xlsx) atau CSV (.csv).',
            'participant_file.max' => 'Ukuran file daftar peserta maksimal 2 MB.',
        ];
    }
}
