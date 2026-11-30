<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\GateScan;
use App\Models\Order;
use App\Models\User;

class TicketValidator
{
    public function normalize(string $code): string
    {
        return strtoupper((string) preg_replace('/\s+/', '', $code));
    }

    /**
     * Pure validation check: does not mutate order state.
     *
     * @return array{valid: bool, code: string, message: string, order: Order|null}
     */
    public function check(string $rawCode): array
    {
        $code = $this->normalize($rawCode);
        $order = Order::with(['items', 'schoolRequest'])->where('booking_code', $code)->first();

        if (! $order) {
            return $this->result(false, 'tidak_ditemukan', 'Tiket tidak ditemukan.');
        }

        if ($order->status !== OrderStatus::Paid) {
            return $this->result(false, 'belum_lunas', 'Pembayaran belum lunas.', $order);
        }

        $visit = $order->visit_date;

        if (! $visit->isToday()) {
            $tanggal = $visit->translatedFormat('d M Y');

            return $visit->isFuture()
                ? $this->result(false, 'belum_waktunya', "Tiket berlaku untuk {$tanggal}. Belum bisa dipakai hari ini.", $order)
                : $this->result(false, 'kedaluwarsa', "Tiket kedaluwarsa. Berlaku untuk {$tanggal}.", $order);
        }

        if ($order->used_at) {
            $waktu = $order->used_at->translatedFormat('d M Y, H.i');

            return $this->result(false, 'sudah_digunakan', "Tiket sudah digunakan pada {$waktu}.", $order);
        }

        return $this->result(true, 'valid', 'Tiket valid.', $order);
    }

    /**
     * Re-run all checks, then atomically mark the ticket as used.
     *
     * @return array{valid: bool, code: string, message: string, order: Order|null}
     */
    public function confirm(string $rawCode, User $staff): array
    {
        $result = $this->check($rawCode);

        if ($result['valid']) {
            $order = $result['order'];

            $updated = Order::whereKey($order->id)
                ->whereNull('used_at')
                ->update(['used_at' => now(), 'used_by' => $staff->id]);

            if ($updated) {
                $order->refresh()->loadMissing(['items', 'schoolRequest']);
                $result = $this->result(
                    true,
                    'masuk',
                    'Tercatat masuk pukul '.$order->used_at->format('H.i').'.',
                    $order
                );
            } else {
                $order->refresh();
                $waktu = $order->used_at->translatedFormat('d M Y, H.i');
                $result = $this->result(false, 'sudah_digunakan', "Tiket sudah digunakan pada {$waktu}.", $order);
            }
        }

        $this->record($result, $staff, $rawCode);

        return $result;
    }

    /**
     * @param  array{valid: bool, code: string, message: string, order: Order|null}  $result
     */
    public function record(array $result, User $staff, string $rawCode, ?string $note = null): void
    {
        GateScan::create([
            'order_id' => $result['order']?->id,
            'scanned_by' => $staff->id,
            'code' => $this->normalize($rawCode),
            'result' => $result['code'] === 'valid' ? 'masuk' : $result['code'],
            'note' => $note,
            'scanned_at' => now(),
        ]);
    }

    /**
     * Cancel a confirmed entry (Admin only, requires reason).
     */
    public function cancelEntry(Order $order, User $admin, string $reason): void
    {
        $order->update([
            'used_at' => null,
            'used_by' => null,
        ]);

        GateScan::create([
            'order_id' => $order->id,
            'scanned_by' => $admin->id,
            'code' => $order->booking_code,
            'result' => 'dibatalkan_masuk',
            'note' => $reason,
            'scanned_at' => now(),
        ]);
    }

    /**
     * @return array{
     *     booking_code: string,
     *     type: string,
     *     school_name: string|null,
     *     visit_date: string,
     *     visitor_count: int,
     *     items: list<array{name: string, quantity: int, bonus: bool}>,
     *     participants: list<array<string, mixed>>|null
     * }
     */
    public function summary(Order $order): array
    {
        $order->loadMissing(['items', 'schoolRequest']);

        return [
            'booking_code' => $order->booking_code,
            'type' => $order->type,
            'school_name' => $order->schoolRequest?->school_name,
            'visit_date' => $order->visit_date->translatedFormat('d M Y'),
            'visitor_count' => $order->visitor_count,
            'items' => $order->items->map(fn ($i) => [
                'name' => $i->item_name,
                'quantity' => $i->quantity,
                'bonus' => (bool) $i->is_bonus,
            ])->values()->all(),
            'participants' => $order->type === 'school' ? ($order->schoolRequest?->participants ?? []) : null,
        ];
    }

    /**
     * @return array{valid: bool, code: string, message: string, order: Order|null}
     */
    private function result(bool $valid, string $code, string $message, ?Order $order = null): array
    {
        return compact('valid', 'code', 'message', 'order');
    }
}
