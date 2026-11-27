<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display the monthly financial report with analytics.
     */
    public function index(Request $request): View
    {
        $month = (int) $request->query('month', Carbon::now()->month);
        $year = (int) $request->query('year', Carbon::now()->year);

        if ($month < 1 || $month > 12) {
            $month = Carbon::now()->month;
        }

        if ($year < 2020 || $year > 2035) {
            $year = Carbon::now()->year;
        }

        $reportData = $this->calculateReportData($month, $year);

        return view('admin.reports.index', array_merge($reportData, [
            'selectedMonth' => $month,
            'selectedYear' => $year,
        ]));
    }

    /**
     * Export the monthly financial report to a formatted CSV file.
     */
    public function export(Request $request): Response
    {
        $month = (int) $request->query('month', Carbon::now()->month);
        $year = (int) $request->query('year', Carbon::now()->year);

        if ($month < 1 || $month > 12) {
            $month = Carbon::now()->month;
        }

        if ($year < 2020 || $year > 2035) {
            $year = Carbon::now()->year;
        }

        $reportData = $this->calculateReportData($month, $year);
        $csv = $this->generateCsvContent($reportData, $month, $year);

        $monthPadded = str_pad((string) $month, 2, '0', STR_PAD_LEFT);
        $filename = "laporan-keuangan-theniceparkrumpin-{$year}-{$monthPadded}.csv";

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Compute financial metrics and transactions for the given period.
     *
     * @return array<string, mixed>
     */
    protected function calculateReportData(int $month, int $year): array
    {
        $orders = Order::with(['user', 'items', 'discount', 'schoolRequest'])
            ->where('status', OrderStatus::Paid)
            ->whereNotNull('paid_at')
            ->whereYear('paid_at', $year)
            ->whereMonth('paid_at', $month)
            ->orderBy('paid_at')
            ->get();

        $totalRevenue = 0.0;
        $totalSubtotal = 0.0;
        $totalDiscount = 0.0;
        $generalRevenue = 0.0;
        $schoolRevenue = 0.0;
        $generalCount = 0;
        $schoolCount = 0;

        $paidTicketsCount = 0;
        $bonusTicketsCount = 0;
        $fastLaneCount = 0;
        $fastLaneRevenue = 0.0;

        $itemBreakdown = [];

        foreach ($orders as $order) {
            $totalRevenue += (float) $order->total_amount;
            $totalSubtotal += (float) $order->subtotal;
            $totalDiscount += (float) $order->discount_amount;

            if ($order->isSchool()) {
                $schoolRevenue += (float) $order->total_amount;
                $schoolCount++;
            } else {
                $generalRevenue += (float) $order->total_amount;
                $generalCount++;
            }

            foreach ($order->items as $item) {
                $qty = (int) $item->quantity;
                $flQty = (int) $item->fast_lane_qty;
                $flPrice = (float) $item->fast_lane_price;
                $lineRev = (float) $item->lineSubtotal();

                if ($item->is_bonus) {
                    $bonusTicketsCount += $qty;
                } else {
                    $paidTicketsCount += $qty;
                }

                $fastLaneCount += $flQty;
                $fastLaneRevenue += ($flQty * $flPrice);

                $itemName = $item->item_name;
                if (! isset($itemBreakdown[$itemName])) {
                    $itemBreakdown[$itemName] = [
                        'name' => $itemName,
                        'paid_qty' => 0,
                        'bonus_qty' => 0,
                        'fast_lane_qty' => 0,
                        'total_revenue' => 0.0,
                    ];
                }

                if ($item->is_bonus) {
                    $itemBreakdown[$itemName]['bonus_qty'] += $qty;
                } else {
                    $itemBreakdown[$itemName]['paid_qty'] += $qty;
                }

                $itemBreakdown[$itemName]['fast_lane_qty'] += $flQty;
                $itemBreakdown[$itemName]['total_revenue'] += $lineRev;
            }
        }

        // Sort items breakdown by revenue descending
        uasort($itemBreakdown, fn ($a, $b) => $b['total_revenue'] <=> $a['total_revenue']);

        return [
            'orders' => $orders,
            'totalRevenue' => $totalRevenue,
            'totalSubtotal' => $totalSubtotal,
            'totalDiscount' => $totalDiscount,
            'totalOrders' => $orders->count(),
            'generalRevenue' => $generalRevenue,
            'generalCount' => $generalCount,
            'schoolRevenue' => $schoolRevenue,
            'schoolCount' => $schoolCount,
            'paidTicketsCount' => $paidTicketsCount,
            'bonusTicketsCount' => $bonusTicketsCount,
            'fastLaneCount' => $fastLaneCount,
            'fastLaneRevenue' => $fastLaneRevenue,
            'itemBreakdown' => array_values($itemBreakdown),
        ];
    }

    /**
     * Generate structured CSV export content with UTF-8 BOM.
     *
     * @param  array<string, mixed>  $data
     */
    protected function generateCsvContent(array $data, int $month, int $year): string
    {
        $monthName = Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y');

        $output = fopen('php://temp', 'r+');
        // Add UTF-8 BOM so Excel opens Indonesian characters correctly
        fwrite($output, "\xEF\xBB\xBF");

        // 1. Report Title & Header Metadata
        fputcsv($output, ['LAPORAN KEUANGAN BULANAN - THE NICE PARK RUMPIN']);
        fputcsv($output, ['Periode', $monthName]);
        fputcsv($output, ['Waktu Ekspor', Carbon::now()->translatedFormat('d F Y, H:i').' WIB']);
        fputcsv($output, []);

        // 2. Executive Summary Metrics
        fputcsv($output, ['RINGKASAN EKSEKUTIF PENDAPATAN']);
        fputcsv($output, ['Total Pendapatan Bersih', 'Rp '.number_format($data['totalRevenue'], 0, ',', '.')]);
        fputcsv($output, ['Total Subtotal Kotor', 'Rp '.number_format($data['totalSubtotal'], 0, ',', '.')]);
        fputcsv($output, ['Total Potongan Diskon', 'Rp '.number_format($data['totalDiscount'], 0, ',', '.')]);
        fputcsv($output, ['Total Transaksi Berhasil (Lunas)', $data['totalOrders'].' Transaksi']);
        fputcsv($output, ['Pendapatan Tiket Umum', 'Rp '.number_format($data['generalRevenue'], 0, ',', '.')." ({$data['generalCount']} Transaksi)"]);
        fputcsv($output, ['Pendapatan Paket Sekolah', 'Rp '.number_format($data['schoolRevenue'], 0, ',', '.')." ({$data['schoolCount']} Transaksi)"]);
        fputcsv($output, ['Total Tiket Berbayar Terjual', $data['paidTicketsCount'].' Tiket']);
        fputcsv($output, ['Total Tiket Promo / Bonus', $data['bonusTicketsCount'].' Tiket']);
        fputcsv($output, ['Total Akses Fast Lane Terjual', $data['fastLaneCount'].' Akses (Rp '.number_format($data['fastLaneRevenue'], 0, ',', '.').')']);
        fputcsv($output, []);

        // 3. Item-level Breakdown Table
        fputcsv($output, ['REKAPITULASI PENJUALAN PER ITEM TIKET / PAKET']);
        fputcsv($output, ['Nama Item', 'Jumlah Berbayar', 'Jumlah Bonus', 'Jumlah Fast Lane', 'Total Pendapatan']);
        foreach ($data['itemBreakdown'] as $row) {
            fputcsv($output, [
                $row['name'],
                $row['paid_qty'],
                $row['bonus_qty'],
                $row['fast_lane_qty'],
                'Rp '.number_format($row['total_revenue'], 0, ',', '.'),
            ]);
        }
        fputcsv($output, []);

        // 4. Detailed Transaction Table
        fputcsv($output, ['RINCIAN SELURUH TRANSAKSI LUNAS']);
        fputcsv($output, [
            'No',
            'Waktu Pembayaran',
            'Kode Booking',
            'Nama Pemesan',
            'Email',
            'No Telepon',
            'Kategori',
            'Tgl Kunjungan',
            'Jumlah Pengunjung',
            'Akses Fast Lane',
            'Subtotal',
            'Diskon',
            'Total Bayar',
        ]);

        foreach ($data['orders'] as $idx => $ord) {
            $totalVis = $ord->totalVisitors();
            $flQty = (int) $ord->items->sum('fast_lane_qty');
            $category = $ord->isSchool() ? 'Paket Sekolah' : 'Tiket Umum';

            fputcsv($output, [
                $idx + 1,
                $ord->paid_at ? $ord->paid_at->translatedFormat('d/m/Y H:i') : '-',
                $ord->booking_code,
                $ord->user->name ?? '-',
                $ord->user->email ?? '-',
                $ord->user->phone ?? '-',
                $category,
                $ord->visit_date->translatedFormat('d/m/Y'),
                $totalVis,
                $flQty,
                (float) $ord->subtotal,
                (float) $ord->discount_amount,
                (float) $ord->total_amount,
            ]);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv ?: '';
    }
}
