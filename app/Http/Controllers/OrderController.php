<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Discount;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Ticket;
use App\Services\BarcodeService;
use App\Services\MidtransService;
use App\Services\OrderCalculationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function create(Request $request): View
    {
        $tickets = Ticket::active()->get();
        $preselectedTicketId = (int) $request->query('ticket_id');
        $fastLanePrice = (float) config('park.fast_lane_price', 25000);
        $maxTicketsPerOrder = (int) config('park.max_tickets_per_order', 20);
        $maxBookingDays = (int) config('park.max_booking_days', 90);
        $activeDiscounts = Discount::active()->get();

        return view('orders.create', compact(
            'tickets',
            'preselectedTicketId',
            'fastLanePrice',
            'maxTicketsPerOrder',
            'maxBookingDays',
            'activeDiscounts'
        ));
    }

    public function store(StoreOrderRequest $request, OrderCalculationService $service): RedirectResponse
    {
        $calculation = $service->calculateGeneralOrder(
            $request->input('tickets', []),
            $request->input('visit_date')
        );

        if ($calculation['total_quantity'] < 1) {
            return back()->withInput()->withErrors(['tickets' => 'Minimal pilih 1 tiket untuk melanjutkan pesanan.']);
        }

        $order = DB::transaction(function () use ($request, $service, $calculation) {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'discount_id' => $calculation['discount_id'],
                'booking_code' => $service->generateBookingCode(),
                'type' => 'general',
                'visit_date' => $request->input('visit_date'),
                'subtotal' => $calculation['subtotal'],
                'discount_amount' => $calculation['discount_amount'],
                'total_amount' => $calculation['total_amount'],
                'status' => OrderStatus::PendingPayment,
                'expires_at' => Carbon::now()->addMinutes((int) config('park.general_expire_minutes', 60)),
            ]);

            foreach ($calculation['items'] as $itemData) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'ticket_id' => $itemData['ticket_id'],
                    'item_name' => $itemData['item_name'],
                    'unit_price' => $itemData['unit_price'],
                    'quantity' => $itemData['quantity'],
                    'fast_lane_qty' => $itemData['fast_lane_qty'],
                    'fast_lane_price' => $itemData['fast_lane_price'],
                    'is_bonus' => $itemData['is_bonus'],
                ]);
            }

            return $order;
        });

        return redirect()->route('orders.checkout', $order)
            ->with('success', 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran sebelum batas waktu berakhir.');
    }

    public function checkout(Order $order, MidtransService $midtransService): View|RedirectResponse
    {
        if ($order->user_id !== auth()->id() && ! auth()->user()->canAccessAdmin()) {
            abort(403, 'Anda tidak memiliki hak akses untuk membuka pesanan ini.');
        }

        if ($order->isPaid()) {
            return redirect()->route('orders.ticket', $order)
                ->with('success', 'Pesanan ini sudah berhasil dibayar! Berikut e-ticket Anda.');
        }

        if ($order->isPendingPayment() && Carbon::now()->greaterThan($order->expires_at)) {
            $order->update(['status' => OrderStatus::Expired]);
        }

        if ($order->isPendingPayment()) {
            $midtransService->checkAndSyncStatus($order);
            if ($order->isPaid()) {
                return redirect()->route('orders.ticket', $order)
                    ->with('success', 'Pembayaran berhasil dikonfirmasi! E-Ticket Anda siap digunakan di gerbang masuk.');
            }
        }

        $order->load(['items.ticket', 'discount', 'latestPayment']);

        $snapData = null;
        if ($order->isPendingPayment()) {
            $snapData = $midtransService->createSnapToken($order);
        }

        $snapJs = config('midtrans.snap_js');
        $clientKey = config('midtrans.client_key');

        return view('orders.checkout', compact('order', 'snapData', 'snapJs', 'clientKey'));
    }

    public function paymentFinish(Order $order, MidtransService $midtransService): RedirectResponse
    {
        if ($order->user_id !== auth()->id() && ! auth()->user()->canAccessAdmin()) {
            abort(403, 'Anda tidak memiliki hak akses.');
        }

        if (! $order->isPaid()) {
            $midtransService->checkAndSyncStatus($order);
        }

        if ($order->isPaid()) {
            return redirect()->route('orders.ticket', $order)
                ->with('success', 'Pembayaran berhasil dikonfirmasi! E-Ticket Anda siap digunakan di gerbang masuk.');
        }

        return redirect()->route('orders.checkout', $order)
            ->with('warning', 'Status pembayaran masih diproses oleh Midtrans. Klik "Sudah Bayar? Cek Status" jika Anda sudah menyelesaikan pembayaran.');
    }

    public function simulatePayment(Order $order, Request $request, MidtransService $midtransService): RedirectResponse
    {
        if ($order->user_id !== auth()->id() && ! auth()->user()->canAccessAdmin()) {
            abort(403, 'Anda tidak memiliki hak akses.');
        }

        if ($order->isPaid()) {
            return redirect()->route('orders.ticket', $order);
        }

        if (! $order->isPendingPayment()) {
            return redirect()->route('orders.show', $order)->with('error', 'Pesanan ini sudah tidak dalam status menunggu pembayaran.');
        }

        $channel = $request->input('channel', 'qris_simulated');
        $midtransService->simulateSandboxPayment($order, $channel);

        return redirect()->route('orders.ticket', $order)
            ->with('success', 'Simulasi pembayaran sandbox berhasil! E-Ticket resmi telah diterbitkan.');
    }

    public function ticket(Order $order, BarcodeService $barcodeService): View|RedirectResponse
    {
        if ($order->user_id !== auth()->id() && ! auth()->user()->canAccessAdmin()) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat tiket ini.');
        }

        if (! $order->isPaid()) {
            return redirect()->route('orders.show', $order)
                ->with('error', 'E-Ticket hanya dapat diakses setelah pesanan berhasil dibayar.');
        }

        $order->load(['items.ticket', 'discount', 'user', 'schoolRequest.package']);

        $barcodeSvg = $barcodeService->generateCode128Svg($order->booking_code, 55, 2);

        return view('orders.ticket', compact('order', 'barcodeSvg'));
    }

    public function ticketPrint(Order $order, BarcodeService $barcodeService): View|RedirectResponse
    {
        if ($order->user_id !== auth()->id() && ! auth()->user()->canAccessAdmin()) {
            abort(403, 'Anda tidak memiliki hak akses.');
        }

        if (! $order->isPaid()) {
            return redirect()->route('orders.show', $order);
        }

        $order->load(['items.ticket', 'discount', 'user', 'schoolRequest.package']);

        $barcodeSvg = $barcodeService->generateCode128Svg($order->booking_code, 65, 2);

        return view('orders.ticket-print', compact('order', 'barcodeSvg'));
    }

    public function ticketPdf(Order $order): Response|RedirectResponse
    {
        if ($order->user_id !== auth()->id() && ! auth()->user()->canAccessAdmin()) {
            abort(403, 'Anda tidak memiliki hak akses.');
        }

        if (! $order->isPaid()) {
            return redirect()->route('orders.show', $order)
                ->with('error', 'E-Ticket hanya dapat diunduh setelah pesanan berhasil dibayar.');
        }

        $order->load(['items.ticket', 'discount', 'user', 'schoolRequest.package']);

        return Pdf::loadView('orders.ticket-pdf', compact('order'))
            ->download("e-ticket-{$order->booking_code}.pdf");
    }

    public function index(): View
    {
        $orders = auth()->user()->orders()
            ->with(['items'])
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order, MidtransService $midtransService): View
    {
        if ($order->user_id !== auth()->id() && ! auth()->user()->canAccessAdmin()) {
            abort(403, 'Anda tidak memiliki hak akses untuk membuka pesanan ini.');
        }

        if ($order->isPendingPayment()) {
            $midtransService->checkAndSyncStatus($order);
        }

        $order->load(['items.ticket', 'discount', 'payments', 'schoolRequest']);

        return view('orders.show', compact('order'));
    }
}
