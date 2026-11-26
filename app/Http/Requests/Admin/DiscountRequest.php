<?php

namespace App\Http\Requests\Admin;

use App\Enums\DiscountType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DiscountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canAccessAdmin() ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $type = $this->input('type');

        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::enum(DiscountType::class)],
            'ticket_id' => ['nullable', 'exists:tickets,id'],
            'value' => [
                Rule::requiredIf(in_array($type, [DiscountType::Percent->value, DiscountType::Fixed->value])),
                'nullable',
                'numeric',
                'min:1',
                Rule::when($type === DiscountType::Percent->value, ['max:100']),
            ],
            'buy_qty' => [
                Rule::requiredIf($type === DiscountType::BuyXGetY->value),
                'nullable',
                'integer',
                'min:1',
            ],
            'free_qty' => [
                Rule::requiredIf($type === DiscountType::BuyXGetY->value),
                'nullable',
                'integer',
                'min:1',
            ],
            'min_qty' => ['nullable', 'integer', 'min:1'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama promo / diskon wajib diisi.',
            'type.required' => 'Tipe diskon wajib dipilih.',
            'value.required' => 'Nilai diskon wajib diisi untuk tipe persentase dan nominal.',
            'value.max' => 'Persentase diskon maksimal 100%.',
            'value.min' => 'Nilai diskon minimal 1.',
            'buy_qty.required' => 'Jumlah beli tiket (X) wajib diisi untuk tipe Beli X Gratis Y.',
            'free_qty.required' => 'Jumlah tiket gratis (Y) wajib diisi untuk tipe Beli X Gratis Y.',
            'start_date.required' => 'Tanggal awal berlaku wajib diisi.',
            'end_date.required' => 'Tanggal akhir berlaku wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal akhir harus sama dengan atau setelah tanggal awal.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'ticket_id' => $this->input('ticket_id') ?: null,
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
