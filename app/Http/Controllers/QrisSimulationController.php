<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\MidtransService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QrisSimulationController extends Controller
{
    /**
     * Check current order payment status (used by checkout polling).
     * Also syncs with Midtrans API for real sandbox payments.
     */
    public function status(Order $order, MidtransService $midtransService): JsonResponse
    {
        // For real Midtrans sandbox tokens, query the API and sync status
        $order->load('latestPayment');
        $payment = $order->latestPayment;

        if ($payment &&
            $payment->midtrans_order_id &&
            ! str_starts_with($payment->snap_token ?? '', 'SANDBOX-SNAP-') &&
            ! str_starts_with($payment->snap_token ?? '', 'SIMULATED-') &&
            ! $order->isPaid()
        ) {
            $midtransService->checkAndSyncStatus($order);
            $order->refresh();
        }

        return response()->json([
            'is_paid' => $order->isPaid(),
            'status' => $order->status->value,
            'status_label' => $order->status->label(),
            'redirect_url' => route('orders.ticket', $order),
        ]);
    }

    /**
     * Mobile-friendly QRIS scan landing page (opened when scanning QR code with phone camera/scanner).
     */
    public function show(Order $order): View|RedirectResponse
    {
        if ($order->isPaid()) {
            return redirect()->route('orders.ticket', $order)
                ->with('success', 'Pesanan ini sudah berhasil dibayar!');
        }

        if ($order->isPendingPayment() && Carbon::now()->greaterThan($order->expires_at)) {
            $order->update(['status' => OrderStatus::Expired]);
        }

        $order->load(['items', 'user']);

        return view('orders.qris-mobile', compact('order'));
    }

    /**
     * Process simulated QRIS payment from mobile scanner or modal.
     */
    public function pay(Request $request, Order $order, MidtransService $midtransService): View|RedirectResponse
    {
        if ($order->isPaid()) {
            return redirect()->route('orders.ticket', $order);
        }

        if ($order->isExpired()) {
            return back()->with('error', 'Waktu pembayaran untuk pesanan ini telah habis (kedaluwarsa).');
        }

        $channel = $request->input('channel', 'qris_sandbox');
        $midtransService->simulateSandboxPayment($order, $channel);

        return view('orders.qris-success', compact('order'));
    }
}
