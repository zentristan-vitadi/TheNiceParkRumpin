<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\SchoolRequestStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SchoolRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        // Metrik
        $ordersTodayCount = Order::whereDate('created_at', $today)->count();
        $pendingPaymentsCount = Order::where('status', OrderStatus::PendingPayment)->count();

        $monthlyRevenue = Order::where('status', OrderStatus::Paid)
            ->whereNotNull('paid_at')
            ->where('paid_at', '>=', $startOfMonth)
            ->sum('total_amount');

        $pendingSchoolRequestsCount = SchoolRequest::where('status', SchoolRequestStatus::Pending)->count();
        $todayCheckedInCount = Order::whereNotNull('used_at')->whereDate('used_at', $today)->count();

        // Pesanan terbaru
        $recentOrders = Order::with(['user', 'items'])
            ->latest()
            ->take(5)
            ->get();

        // Pengajuan sekolah terbaru
        $recentSchoolRequests = SchoolRequest::with(['user', 'package'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'ordersTodayCount',
            'pendingPaymentsCount',
            'monthlyRevenue',
            'pendingSchoolRequestsCount',
            'todayCheckedInCount',
            'recentOrders',
            'recentSchoolRequests'
        ));
    }
}
