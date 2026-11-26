<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SchoolPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price_per_person' => ['required', 'numeric', 'min:0'],
            'min_participants' => ['required', 'integer', 'min:1'],
            'inclusions' => ['nullable', 'array'],
            'inclusions.*' => ['nullable', 'string'],
            'inclusions_text' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama paket sekolah wajib diisi.',
            'price_per_person.required' => 'Harga per peserta wajib diisi.',
            'price_per_person.numeric' => 'Harga harus berupa angka nominal.',
            'min_participants.required' => 'Jumlah minimal peserta wajib diisi.',
            'min_participants.integer' => 'Minimal peserta harus berupa bilangan bulat.',
            'min_participants.min' => 'Minimal peserta setidaknya 1 orang.',
            'image_file.image' => 'File gambar harus berupa file foto/gambar yang valid.',
            'image_file.max' => 'Ukuran file foto maksimal 2 MB.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $inclusions = $this->input('inclusions', []);

        if ($this->filled('inclusions_text')) {
            $lines = preg_split('/\r\n|\r|\n/', (string) $this->input('inclusions_text'));
            $inclusions = array_values(array_filter(array_map('trim', $lines ?: [])));
        }

        $this->merge([
            'inclusions' => $inclusions,
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
