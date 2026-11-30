<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MidtransService
{
    /**
     * Request a Snap Token from Midtrans API for the given Order.
     *
     * @return array{
     *     snap_token: string,
     *     redirect_url: string,
     *     midtrans_order_id: string,
     *     is_mock: bool
     * }
     */
    public function createSnapToken(Order $order): array
    {
        // 1. Check if order already has an active, valid pending payment with snap_token
        $existingPayment = $order->latestPayment;
        if ($existingPayment && $existingPayment->snap_token && $existingPayment->transaction_status === 'pending' && $order->expires_at->isFuture()) {
            return [
                'snap_token' => $existingPayment->snap_token,
                'redirect_url' => "https://app.sandbox.midtrans.com/snap/v2/vtweb/{$existingPayment->snap_token}",
                'midtrans_order_id' => $existingPayment->midtrans_order_id,
                'is_mock' => str_starts_with($existingPayment->snap_token, 'SANDBOX-SNAP-'),
            ];
        }

        $serverKey = config('midtrans.server_key', '');
        $snapUrl = config('midtrans.snap_url');

        // Form unique Midtrans order id (append timestamp if retrying)
        $previousAttempts = Payment::where('order_id', $order->id)->count();
        $midtransOrderId = $previousAttempts > 0
            ? "{$order->booking_code}-{$previousAttempts}"
            : $order->booking_code;

        $grossAmount = (int) round((float) $order->total_amount);

        // 2. Build Item Details
        $itemDetails = [];
        foreach ($order->items as $item) {
            $itemDetails[] = [
                'id' => (string) ($item->ticket_id ?? $item->school_package_id ?? $item->id),
                'price' => (int) round((float) $item->unit_price),
                'quantity' => (int) $item->quantity,
                'name' => mb_substr($item->item_name, 0, 50),
            ];

            if ($item->fast_lane_qty > 0) {
                $itemDetails[] = [
                    'id' => 'FL-'.$item->id,
                    'price' => (int) round((float) $item->fast_lane_price),
                    'quantity' => (int) $item->fast_lane_qty,
                    'name' => 'Fast Lane: '.mb_substr($item->item_name, 0, 35),
                ];
            }
        }

        // Add discount as negative item if present (so item sum matches gross_amount)
        if ((float) $order->discount_amount > 0) {
            $itemDetails[] = [
                'id' => 'DISC-'.($order->discount_id ?? 'PROMO'),
                'price' => -1 * (int) round((float) $order->discount_amount),
                'quantity' => 1,
                'name' => 'Potongan Diskon Promo',
            ];
        }

        // Calculate expiry in minutes (min 5 minutes, max remaining)
        $remainingMinutes = max(5, Carbon::now()->diffInMinutes($order->expires_at, false));

        $payload = [
            'transaction_details' => [
                'order_id' => $midtransOrderId,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => $order->user->name,
                'email' => $order->user->email,
                'phone' => $order->user->phone ?? '081234567890',
            ],
            'expiry' => [
                'start_time' => Carbon::now()->format('Y-m-d H:i:s O'),
                'unit' => 'minute',
                'duration' => (int) $remainingMinutes,
            ],
        ];

        // 3. Make HTTP request to Midtrans Snap API (with graceful fallback for offline / mock testing)
        $snapToken = null;
        $redirectUrl = null;
        $isMock = false;

        $isTestKey = empty($serverKey) || str_contains($serverKey, 'sandbox-test-key') || str_contains($serverKey, 'your-server-key');

        if (! $isTestKey) {
            try {
                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic '.base64_encode($serverKey.':'),
                ])->timeout(8)->post($snapUrl, $payload);

                if ($response->successful()) {
                    $snapToken = $response->json('token');
                    $redirectUrl = $response->json('redirect_url');
                } else {
                    Log::warning('Midtrans Snap API responded with error: '.$response->body());
                }
            } catch (Exception $e) {
                Log::error('Midtrans connection exception: '.$e->getMessage());
            }
        }

        // Fallback mock token for sandbox simulation / local testing without live key
        if (! $snapToken) {
            $isMock = true;
            $snapToken = 'SANDBOX-SNAP-'.Str::random(32);
            $redirectUrl = "https://app.sandbox.midtrans.com/snap/v2/vtweb/{$snapToken}";
        }

        // 4. Record Payment record
        Payment::create([
            'order_id' => $order->id,
            'midtrans_order_id' => $midtransOrderId,
            'snap_token' => $snapToken,
            'transaction_status' => 'pending',
            'payment_type' => null,
            'gross_amount' => $grossAmount,
            'paid_at' => null,
            'raw_response' => [
                'token' => $snapToken,
                'redirect_url' => $redirectUrl,
                'is_mock' => $isMock,
            ],
        ]);

        return [
            'snap_token' => $snapToken,
            'redirect_url' => $redirectUrl,
            'midtrans_order_id' => $midtransOrderId,
            'is_mock' => $isMock,
        ];
    }

    /**
     * Query Midtrans transaction status API and sync order status.
     * Essential for local dev where webhooks can't reach localhost,
     * and also as a manual refresh mechanism.
     *
     * @return array{is_paid: bool, transaction_status: string|null, payment_type: string|null}
     */
    public function checkAndSyncStatus(Order $order): array
    {
        $order->load('latestPayment');
        $payment = $order->latestPayment;

        if (! $payment || ! $payment->midtrans_order_id) {
            return ['is_paid' => false, 'transaction_status' => null, 'payment_type' => null];
        }

        // Already paid — no need to call API
        if ($order->isPaid()) {
            return ['is_paid' => true, 'transaction_status' => 'settlement', 'payment_type' => $payment->payment_type];
        }

        $serverKey = config('midtrans.server_key', '');
        $isProd = config('midtrans.is_production', false);
        $baseUrl = $isProd
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';

        $midtransOrderId = $payment->midtrans_order_id;

        // Skip real API call for fully-mocked/simulated tokens
        if (str_starts_with($payment->snap_token ?? '', 'SANDBOX-SNAP-') ||
            str_starts_with($payment->snap_token ?? '', 'SIMULATED-')) {
            return ['is_paid' => false, 'transaction_status' => 'pending', 'payment_type' => null];
        }

        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Basic '.base64_encode($serverKey.':'),
            ])->timeout(8)->get("{$baseUrl}/{$midtransOrderId}/status");

            if (! $response->successful()) {
                Log::warning("Midtrans status check failed for {$midtransOrderId}: ".$response->body());

                return ['is_paid' => false, 'transaction_status' => null, 'payment_type' => null];
            }

            $data = $response->json();
            $transactionStatus = $data['transaction_status'] ?? null;
            $paymentType = $data['payment_type'] ?? null;

            if (! empty($transactionStatus)) {
                // Reuse the handleNotification logic to sync order/payment state.
                // Skip signature verification because this response came directly
                // from Midtrans API authenticated with our server key.
                $this->handleNotification($data, true);
                $order->refresh();
            }

            return [
                'is_paid' => $order->isPaid(),
                'transaction_status' => $transactionStatus,
                'payment_type' => $paymentType,
            ];
        } catch (Exception $e) {
            Log::error("Midtrans status check exception for {$midtransOrderId}: ".$e->getMessage());

            return ['is_paid' => false, 'transaction_status' => null, 'payment_type' => null];
        }
    }

    /**
     * Verify Midtrans SHA512 signature key.
     */
    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $serverKey = config('midtrans.server_key', '');
        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        return hash_equals($expected, $signatureKey);
    }

    /**
     * Process incoming notification payload from Midtrans.
     *
     * @param  array<string, mixed>  $payload
     * @return array{success: bool, status: string, message: string}
     */
    public function handleNotification(array $payload, bool $skipSignatureVerification = false): array
    {
        $midtransOrderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');
        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = (string) ($payload['fraud_status'] ?? 'accept');
        $paymentType = (string) ($payload['payment_type'] ?? 'midtrans');

        // Extract base booking code (preserve NPR-YYYYMMDD-XXXXXX and only strip trailing attempt number if present)
        $order = Order::where('booking_code', $midtransOrderId)->first();

        if (! $order) {
            $baseBookingCode = preg_replace('/-\d+$/', '', $midtransOrderId);
            $order = Order::where('booking_code', $baseBookingCode)->first();
        }

        if (! $order) {
            $order = Payment::where('midtrans_order_id', $midtransOrderId)->first()?->order;
        }

        if (! $order) {
            return [
                'success' => false,
                'status' => 'not_found',
                'message' => "Order dengan kode {$midtransOrderId} tidak ditemukan.",
            ];
        }

        // Verify signature if signature key provided (skip when synced directly from Midtrans API)
        if (! $skipSignatureVerification && ! empty($signatureKey) && ! $this->verifySignature($midtransOrderId, $statusCode, $grossAmount, $signatureKey)) {
            Log::warning("Midtrans Invalid Signature for order {$midtransOrderId}");

            return [
                'success' => false,
                'status' => 'invalid_signature',
                'message' => 'Tanda tangan transaksi (signature key) tidak valid.',
            ];
        }

        // Idempotency: if already paid, do not re-process
        if ($order->isPaid()) {
            return [
                'success' => true,
                'status' => 'already_paid',
                'message' => 'Pesanan sudah berstatus berhasil sebelumnya.',
            ];
        }

        // Update or create payment record
        $payment = Payment::firstOrNew(['midtrans_order_id' => $midtransOrderId]);
        $payment->order_id = $order->id;
        $payment->transaction_status = $transactionStatus;
        $payment->payment_type = $paymentType;
        $payment->gross_amount = (float) $grossAmount;
        $payment->raw_response = $payload;

        if ($transactionStatus === 'capture' || $transactionStatus === 'settlement') {
            if ($fraudStatus === 'accept' || $transactionStatus === 'settlement') {
                $paidAt = Carbon::now();
                $payment->paid_at = $paidAt;
                $payment->save();

                $order->update([
                    'status' => OrderStatus::Paid,
                    'paid_at' => $paidAt,
                ]);

                return [
                    'success' => true,
                    'status' => 'paid',
                    'message' => 'Pembayaran berhasil dikonfirmasi.',
                ];
            }
        } elseif ($transactionStatus === 'pending') {
            $payment->save();
            $order->update([
                'status' => OrderStatus::PendingPayment,
            ]);

            return [
                'success' => true,
                'status' => 'pending',
                'message' => 'Menunggu penyelesaian pembayaran.',
            ];
        } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire'])) {
            $payment->save();

            $newStatus = $transactionStatus === 'expire' ? OrderStatus::Expired : OrderStatus::Cancelled;
            $order->update([
                'status' => $newStatus,
            ]);

            return [
                'success' => true,
                'status' => $transactionStatus,
                'message' => "Transaksi {$transactionStatus}.",
            ];
        }

        $payment->save();

        return [
            'success' => true,
            'status' => $transactionStatus,
            'message' => 'Status transaksi diperbarui.',
        ];
    }

    /**
     * Direct sandbox payment simulator for local/testing convenience.
     */
    public function simulateSandboxPayment(Order $order, string $paymentType = 'qris'): void
    {
        $now = Carbon::now();

        $order->update([
            'status' => OrderStatus::Paid,
            'paid_at' => $now,
        ]);

        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'midtrans_order_id' => $order->booking_code,
                'snap_token' => 'SIMULATED-PAID-'.Str::random(16),
                'transaction_status' => 'settlement',
                'payment_type' => $paymentType,
                'gross_amount' => $order->total_amount,
                'paid_at' => $now,
                'raw_response' => [
                    'simulated' => true,
                    'channel' => $paymentType,
                    'timestamp' => $now->toIso8601String(),
                ],
            ]
        );
    }
}
