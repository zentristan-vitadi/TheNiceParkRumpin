<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket_{{ $order->booking_code }}_TheNiceParkRumpin</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            body {
                background: white !important;
                color: black !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print {
                display: none !important;
            }
            .ticket-card {
                border: 2px solid #1E6B3B !important;
                box-shadow: none !important;
                page-break-inside: avoid;
            }
        }
        @page {
            size: A4 portrait;
            margin: 1cm;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans text-gray-900 antialiased p-4 sm:p-8">
    <!-- Non-print action header -->
    <div class="no-print max-w-3xl mx-auto mb-6 flex items-center justify-between p-4 bg-white rounded-2xl shadow-sm border border-gray-200">
        <div class="flex items-center gap-2">
            <span class="font-bold text-sm text-brand-dark">Pratinjau Cetak / PDF E-Ticket</span>
            <span class="text-xs text-gray-500 font-mono">({{ $order->booking_code }})</span>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="px-5 py-2 bg-brand-primary text-white text-xs font-bold rounded-xl shadow-sm hover:bg-brand-primary/90 transition-colors">
                Cetak / Simpan PDF
            </button>
            <button onclick="window.close()" class="px-4 py-2 bg-gray-100 text-gray-700 text-xs font-semibold rounded-xl hover:bg-gray-200 transition-colors">
                Tutup
            </button>
        </div>
    </div>

    <!-- Official Printable Ticket -->
    <div class="max-w-3xl mx-auto bg-white rounded-3xl border-2 border-brand-primary shadow-soft overflow-hidden ticket-card">
        <!-- Header -->
        <div class="bg-brand-primary p-6 text-white flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-white p-1 shrink-0">
                    <img src="{{ asset('assets/logo-niceparkrumpin.png') }}" alt="Logo" class="w-full h-full object-cover rounded-full">
                </div>
                <div>
                    <h1 class="font-heading font-extrabold text-2xl tracking-tight text-white">THE NICE PARK RUMPIN</h1>
                    <p class="text-xs text-brand-secondary font-semibold uppercase tracking-wider">Tiket Elektronik Masuk Resmi</p>
                    <p class="text-[11px] text-white/80">Rabak, Kec. Rumpin, Kabupaten Bogor, Jawa Barat</p>
                </div>
            </div>
            <div class="text-right">
                <span class="text-[10px] uppercase tracking-wider text-white/70 block">Kode Booking</span>
                <span class="font-mono font-extrabold text-xl text-brand-secondary">{{ $order->booking_code }}</span>
                <span class="inline-block px-2.5 py-0.5 rounded text-[10px] font-bold bg-white text-brand-primary mt-1">
                    {{ $order->isPaid() ? 'LUNAS / VALID' : 'BELUM LUNAS' }}
                </span>
            </div>
        </div>

        <!-- Body Grid -->
        <div class="p-8 grid grid-cols-12 gap-8 items-start">
            <!-- Left Info (8 cols) -->
            <div class="col-span-8 space-y-6">
                <div class="grid grid-cols-2 gap-4 text-xs pb-4 border-b border-gray-200">
                    <div>
                        <span class="text-gray-500 uppercase font-bold text-[10px] block">Nama Pemesan</span>
                        <span class="font-bold text-sm text-gray-900 mt-0.5 block">{{ $order->user->name }}</span>
                        <span class="text-gray-500 text-xs">{{ $order->user->email }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 uppercase font-bold text-[10px] block">Tanggal Kunjungan</span>
                        <span class="font-bold text-sm text-brand-primary mt-0.5 block">
                            {{ $order->visit_date->translatedFormat('l, d F Y') }}
                        </span>
                        <span class="text-gray-500 text-xs">Jam Buka: 09.00 - 17.45 WIB</span>
                    </div>
                </div>

                <div>
                    <span class="text-gray-500 uppercase font-bold text-[10px] block mb-2">Daftar Tiket & Wahana</span>
                    <table class="w-full text-xs text-left">
                        <thead>
                            <tr class="border-b border-gray-200 text-gray-400 font-semibold text-[10px] uppercase">
                                <th class="pb-1">Jenis Tiket</th>
                                <th class="pb-1 text-center">Jumlah</th>
                                <th class="pb-1 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="py-2 font-medium">
                                        {{ $item->item_name }}
                                        @if($item->fast_lane_qty > 0)
                                            <span class="block text-[10px] text-brand-primary">+ Fast Lane ({{ $item->fast_lane_qty }} tiket)</span>
                                        @endif
                                    </td>
                                    <td class="py-2 text-center font-bold">{{ $item->quantity }}</td>
                                    <td class="py-2 text-right font-bold">Rp {{ number_format($item->lineSubtotal(), 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t-2 border-gray-300 font-bold text-sm">
                                <td colspan="2" class="pt-3 text-gray-900">Total Pembayaran (Lunas)</td>
                                <td class="pt-3 text-right text-brand-primary font-extrabold text-base">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if($order->isSchool() && $order->schoolRequest)
                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-200 text-xs">
                        <span class="font-bold">Rombongan Sekolah: {{ $order->schoolRequest->school_name }}</span>
                        <p class="text-gray-600 text-[11px] mt-0.5">PIC: {{ $order->schoolRequest->pic_name }} ({{ $order->schoolRequest->pic_phone }}) • Total {{ $order->schoolRequest->participant_count }} Peserta</p>
                    </div>
                @endif
            </div>

            <!-- Right Stub (4 cols) -->
            <div class="col-span-4 flex flex-col items-center text-center p-4 bg-gray-50 rounded-2xl border border-gray-200">
                <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-2">Pindai Masuk Gerbang</span>
                <div class="p-2 bg-white rounded-xl border border-gray-300 shadow-sm mb-3">
                    <img src="{{ $order->qr_data_uri }}"
                         alt="QR code tiket {{ $order->booking_code }}"
                         width="180"
                         height="180"
                         class="mx-auto">
                </div>
                <div class="w-full">
                    {!! $barcodeSvg !!}
                    <span class="font-mono text-xs font-bold tracking-wider text-gray-800 block mt-1">
                        {{ $order->booking_code }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Footer Rules -->
        <div class="bg-gray-50 px-8 py-4 border-t border-gray-200 text-[10px] text-gray-600 leading-relaxed">
            <strong>Petunjuk Penggunaan:</strong> Tunjukkan tiket fisik atau berkas PDF ini di gerbang masuk utama The Nice Park Rumpin untuk verifikasi turnstile dan penukaran gelang tanda masuk. Tiket hanya sah digunakan pada tanggal kunjungan yang tertera.
        </div>
    </div>

    <script>
        window.addEventListener('load', function() {
            setTimeout(function() {
                window.print();
            }, 600);
        });
    </script>
</body>
</html>
