<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCustomer() ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $maxDays = (int) config('park.max_booking_days', 90);
        $maxDate = Carbon::today()->addDays($maxDays)->toDateString();

        return [
            'visit_date' => [
                'required',
                'date',
                'after_or_equal:today',
                "before_or_equal:{$maxDate}",
            ],
            'tickets' => ['required', 'array', 'min:1'],
            'tickets.*.quantity' => ['nullable', 'integer', 'min:0'],
            'tickets.*.fast_lane_qty' => ['nullable', 'integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $maxDays = config('park.max_booking_days', 90);

        return [
            'visit_date.required' => 'Tanggal kunjungan wajib dipilih.',
            'visit_date.after_or_equal' => 'Tanggal kunjungan tidak boleh sebelum hari ini.',
            'visit_date.before_or_equal' => "Pemesanan maksimal dapat dilakukan hingga {$maxDays} hari ke depan.",
            'tickets.required' => 'Pilih minimal satu tiket untuk melanjutkan pemesanan.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $tickets = (array) $this->input('tickets', []);
            $totalQty = 0;
            $maxTickets = (int) config('park.max_tickets_per_order', 20);

            foreach ($tickets as $ticketId => $item) {
                $qty = (int) ($item['quantity'] ?? 0);
                $fastLaneQty = (int) ($item['fast_lane_qty'] ?? 0);

                if ($fastLaneQty > $qty) {
                    $validator->errors()->add(
                        "tickets.{$ticketId}.fast_lane_qty",
                        'Jumlah tiket Fast Lane tidak boleh melebihi jumlah tiket reguler pada jenis yang sama.'
                    );
                }

                $totalQty += $qty;
            }

            if ($totalQty < 1) {
                $validator->errors()->add('tickets', 'Jumlah total tiket yang dipesan minimal 1 tiket.');
            }

            if ($totalQty > $maxTickets) {
                $validator->errors()->add(
                    'tickets',
                    "Maksimal pemesanan tiket umum adalah {$maxTickets} tiket. Untuk kunjungan kelompok/rombongan lebih dari {$maxTickets} orang, silakan ajukan melalui jalur Paket Sekolah."
                );
            }
        });
    }
}
