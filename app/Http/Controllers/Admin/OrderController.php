<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\BarcodeService;
use App\Services\ParticipantFileService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $usage = $request->query('usage');
        $type = $request->query('type');
        $dateFilter = $request->query('date');

        $query = Order::with(['user', 'items', 'schoolRequest'])
            ->latest('created_at');

        // Search by booking code, user, or school name
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('schoolRequest', function ($sq) use ($search) {
                        $sq->where('school_name', 'like', "%{$search}%");
                    });
            });
        }

        // Status Filter
        if ($status && in_array($status, ['menunggu_pembayaran', 'lunas', 'kedaluwarsa', 'dibatalkan'])) {
            $query->where('status', $status);
        }

        // Usage Filter
        if ($usage === 'belum_digunakan') {
            $query->whereNull('used_at');
        } elseif ($usage === 'sudah_digunakan') {
            $query->whereNotNull('used_at');
        }

        // Type Filter
        if ($type && in_array($type, ['general', 'school'])) {
            $query->where('type', $type);
        }

        // Date Filter
        if ($dateFilter === 'today') {
            $query->whereDate('visit_date', Carbon::today());
        } elseif ($dateFilter && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFilter)) {
            $query->whereDate('visit_date', $dateFilter);
        }

        $orders = $query->paginate(15)->withQueryString();

        // Operational Summary Stats
        $today = Carbon::today();
        $stats = [
            'total_orders' => Order::count(),
            'paid_orders' => Order::where('status', OrderStatus::Paid)->count(),
            'today_visits' => Order::where('status', OrderStatus::Paid)->whereDate('visit_date', $today)->count(),
            'today_checked_in' => Order::whereNotNull('used_at')->whereDate('used_at', $today)->count(),
        ];

        return view('admin.orders.index', compact(
            'orders',
            'stats',
            'search',
            'status',
            'usage',
            'type',
            'dateFilter'
        ));
    }

    public function show(Order $order, BarcodeService $barcodeService): View
    {
        $order->load(['user', 'items.ticket', 'discount', 'payments', 'schoolRequest.package']);

        $barcodeSvg = $barcodeService->generateCode128Svg($order->booking_code, 50, 2);
        $qrCodeSvg = $barcodeService->generateQrPlaceholderSvg($order->booking_code, 130);

        $totalVisitors = $order->totalVisitors();
        $fastLaneQty = (int) $order->items->sum('fast_lane_qty');

        return view('admin.orders.show', compact(
            'order',
            'barcodeSvg',
            'qrCodeSvg',
            'totalVisitors',
            'fastLaneQty'
        ));
    }

    public function markUsed(Request $request, Order $order): RedirectResponse
    {
        if (! $order->isPaid()) {
            return back()->with('error', "Gagal validasi: Pesanan {$order->booking_code} belum berstatus LUNAS (Status saat ini: {$order->status->label()}). Pengunjung tidak diperbolehkan masuk.");
        }

        if ($order->isUsed()) {
            return back()->with('error', "PERINGATAN! Tiket dengan kode {$order->booking_code} SUDAH PERNAH DIGUNAKAN pada ".$order->used_at->translatedFormat('d F Y, H:i').' WIB. Cegah akses ganda!');
        }

        $order->update([
            'used_at' => Carbon::now(),
        ]);

        $totalVisitors = $order->totalVisitors();
        $fastLane = (int) $order->items->sum('fast_lane_qty');
        $fastLaneNote = $fastLane > 0 ? " Termasuk {$fastLane} gelang akses Fast Lane." : '';

        return back()->with('success', "Validasi Berhasil! Tiket {$order->booking_code} telah ditandai DIGUNAKAN. Silakan serahkan {$totalVisitors} gelang tanda masuk.{$fastLaneNote}");
    }

    public function quickScan(Request $request): RedirectResponse
    {
        $request->validate([
            'booking_code' => ['required', 'string'],
        ], [
            'booking_code.required' => 'Masukkan atau pindai kode booking terlebih dahulu.',
        ]);

        $code = trim($request->booking_code);
        $order = Order::where('booking_code', $code)->first();

        if (! $order) {
            return back()->with('error', "Kode booking '{$code}' tidak ditemukan di sistem database.");
        }

        // If direct validate action requested
        if ($request->input('action') === 'validate') {
            if (! $order->isPaid()) {
                return redirect()->route('admin.orders.show', $order)
                    ->with('error', "Pesanan ditemukan namun statusnya belum lunas ({$order->status->label()}).");
            }

            if ($order->isUsed()) {
                return redirect()->route('admin.orders.show', $order)
                    ->with('error', 'Tiket sudah pernah digunakan pada '.$order->used_at->translatedFormat('d F Y, H:i').' WIB.');
            }

            $order->update(['used_at' => Carbon::now()]);
            $totalVisitors = $order->totalVisitors();

            return redirect()->route('admin.orders.show', $order)
                ->with('success', "Check-in Berhasil! Tiket {$order->booking_code} telah divalidasi ({$totalVisitors} pengunjung).");
        }

        return redirect()->route('admin.orders.show', $order);
    }

    public function exportManifest(Order $order, ParticipantFileService $fileService): Response|RedirectResponse
    {
        if (! $order->isSchool() || ! $order->schoolRequest) {
            return back()->with('error', 'Hanya pesanan paket sekolah yang memiliki data manifest peserta.');
        }

        $participants = $order->schoolRequest->participants ?? [];
        $csv = $fileService->exportToCsv($participants);
        $filename = 'manifest-gerbang-'.Str::slug($order->schoolRequest->school_name).'-'.$order->booking_code.'.csv';

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
