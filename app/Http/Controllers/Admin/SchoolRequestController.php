<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\SchoolRequestStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SchoolRequest;
use App\Services\OrderCalculationService;
use App\Services\ParticipantFileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SchoolRequestController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $query = SchoolRequest::with(['user', 'package', 'reviewer'])
            ->latest('created_at');

        if ($status && in_array($status, ['menunggu', 'disetujui', 'ditolak'])) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('school_name', 'like', "%{$search}%")
                    ->orWhere('pic_name', 'like', "%{$search}%")
                    ->orWhere('pic_phone', 'like', "%{$search}%");
            });
        }

        $requests = $query->paginate(15)->withQueryString();

        $stats = [
            'all' => SchoolRequest::count(),
            'pending' => SchoolRequest::where('status', SchoolRequestStatus::Pending)->count(),
            'approved' => SchoolRequest::where('status', SchoolRequestStatus::Approved)->count(),
            'rejected' => SchoolRequest::where('status', SchoolRequestStatus::Rejected)->count(),
        ];

        return view('admin.school-requests.index', compact('requests', 'stats', 'status', 'search'));
    }

    public function show(SchoolRequest $schoolRequest): View
    {
        $schoolRequest->load(['user', 'package', 'reviewer', 'order.items']);

        return view('admin.school-requests.show', compact('schoolRequest'));
    }

    public function approve(Request $request, SchoolRequest $schoolRequest, OrderCalculationService $calculationService): RedirectResponse
    {
        if (! $schoolRequest->isPending()) {
            return back()->with('error', 'Hanya pengajuan dengan status "Menunggu Persetujuan" yang dapat disetujui.');
        }

        DB::transaction(function () use ($request, $schoolRequest, $calculationService) {
            $schoolRequest->update([
                'status' => SchoolRequestStatus::Approved,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            $package = $schoolRequest->package;
            $unitPrice = (float) $package->price_per_person;
            $quantity = $schoolRequest->participant_count;
            $subtotal = $unitPrice * $quantity;
            $bookingCode = $calculationService->generateBookingCode();

            $order = Order::create([
                'user_id' => $schoolRequest->user_id,
                'school_request_id' => $schoolRequest->id,
                'discount_id' => null,
                'booking_code' => $bookingCode,
                'type' => 'school',
                'visit_date' => $schoolRequest->visit_date,
                'subtotal' => $subtotal,
                'discount_amount' => 0,
                'total_amount' => $subtotal,
                'status' => OrderStatus::PendingPayment,
                'expires_at' => now()->addHours((int) config('park.school_expire_hours', 24)),
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'school_package_id' => $package->id,
                'ticket_id' => null,
                'item_name' => 'Paket Edukasi: '.$package->name,
                'unit_price' => $unitPrice,
                'quantity' => $quantity,
                'fast_lane_qty' => 0,
                'fast_lane_price' => 0,
                'is_bonus' => false,
            ]);
        });

        return back()->with('success', 'Pengajuan rombongan sekolah berhasil disetujui! Tagihan pesanan telah diterbitkan untuk pelanggan.');
    }

    public function reject(Request $request, SchoolRequest $schoolRequest): RedirectResponse
    {
        if (! $schoolRequest->isPending()) {
            return back()->with('error', 'Hanya pengajuan dengan status "Menunggu Persetujuan" yang dapat ditolak.');
        }

        $request->validate([
            'rejection_reason' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi agar pemohon mengetahui penyebabnya.',
            'rejection_reason.min' => 'Alasan penolakan minimal 10 karakter.',
        ]);

        $schoolRequest->update([
            'status' => SchoolRequestStatus::Rejected,
            'rejection_reason' => $request->rejection_reason,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Pengajuan rombongan sekolah telah ditolak dan catatan telah disimpan.');
    }

    public function exportParticipants(SchoolRequest $schoolRequest, ParticipantFileService $fileService): Response
    {
        $participants = $schoolRequest->participants ?? [];
        $csv = $fileService->exportToCsv($participants);
        $filename = 'daftar-peserta-'.Str::slug($schoolRequest->school_name).'.csv';

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
