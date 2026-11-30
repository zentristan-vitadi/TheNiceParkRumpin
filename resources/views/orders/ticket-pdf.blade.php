<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Ticket {{ $order->booking_code }} - The Nice Park Rumpin</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1B2A21;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        .card {
            border: 2px solid #1E6B3B;
            border-radius: 12px;
            overflow: hidden;
        }
        .header {
            background-color: #1E6B3B;
            color: #FFFFFF;
            padding: 18px 22px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-title {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 4px 0;
        }
        .header-sub {
            font-size: 10px;
            color: #E8F3EC;
            margin: 0;
        }
        .booking-code {
            font-family: monospace;
            font-size: 15px;
            font-weight: bold;
            color: #F7C61E;
        }
        .badge {
            display: inline-block;
            background: #FFFFFF;
            color: #1E6B3B;
            font-size: 9px;
            font-weight: bold;
            padding: 3px 8px;
            border-radius: 4px;
            margin-top: 4px;
        }
        .body-table {
            width: 100%;
            border-collapse: collapse;
        }
        .body-left {
            width: 64%;
            padding: 18px 22px;
            vertical-align: top;
        }
        .body-right {
            width: 36%;
            padding: 18px 16px;
            vertical-align: top;
            text-align: center;
            background-color: #FAFBF9;
            border-left: 1px dashed #D9E3DC;
        }
        .label {
            font-size: 9px;
            text-transform: uppercase;
            color: #5C6B61;
            font-weight: bold;
            display: block;
            margin-bottom: 2px;
        }
        .value {
            font-size: 12px;
            font-weight: bold;
            color: #1B2A21;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        .items-table th {
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            color: #5C6B61;
            border-bottom: 1px solid #D9E3DC;
            padding: 6px 4px;
        }
        .items-table td {
            padding: 7px 4px;
            border-bottom: 1px solid #EEF1EF;
            font-size: 11px;
        }
        .total-row td {
            border-top: 2px solid #1E6B3B;
            border-bottom: none;
            padding-top: 10px;
            font-weight: bold;
            font-size: 13px;
            color: #1E6B3B;
        }
        .school-box {
            margin-top: 12px;
            padding: 10px;
            background-color: #E8F3EC;
            border: 1px solid #68B647;
            border-radius: 6px;
            font-size: 11px;
        }
        .qr-box {
            background: #FFFFFF;
            border: 1px solid #D9E3DC;
            border-radius: 8px;
            padding: 10px;
            display: inline-block;
            margin: 10px 0;
        }
        .used-note {
            margin-top: 10px;
            padding: 6px 8px;
            background: #EEF1EF;
            border-radius: 6px;
            font-size: 10px;
            color: #5C6B61;
            font-weight: bold;
        }
        .footer {
            background-color: #FAFBF9;
            border-top: 1px solid #D9E3DC;
            padding: 12px 22px;
            font-size: 9px;
            color: #5C6B61;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <table class="header-table">
                <tr>
                    <td style="width: 52px; vertical-align: middle;">
                        <img src="{{ public_path('assets/logo-niceparkrumpin.png') }}" alt="Logo" width="44" height="44" style="border-radius: 22px; background: #fff; padding: 2px;">
                    </td>
                    <td style="vertical-align: middle;">
                        <p class="header-title">THE NICE PARK RUMPIN</p>
                        <p class="header-sub">Tiket Elektronik Masuk Resmi • Rumpin, Bogor</p>
                    </td>
                    <td style="text-align: right; vertical-align: middle;">
                        <span style="font-size: 9px; color: #E8F3EC; display: block;">KODE BOOKING</span>
                        <span class="booking-code">{{ $order->booking_code }}</span><br>
                        <span class="badge">{{ $order->isPaid() ? 'LUNAS / VALID' : 'BELUM LUNAS' }}</span>
                    </td>
                </tr>
            </table>
        </div>

        <table class="body-table">
            <tr>
                <td class="body-left">
                    <table style="width: 100%; border-collapse: collapse; margin-bottom: 12px;">
                        <tr>
                            <td style="width: 50%; vertical-align: top;">
                                <span class="label">Nama Pemesan</span>
                                <span class="value">{{ $order->user->name }}</span><br>
                                <span style="font-size: 10px; color: #5C6B61;">{{ $order->user->email }}</span>
                            </td>
                            <td style="width: 50%; vertical-align: top;">
                                <span class="label">Tanggal Kunjungan</span>
                                <span class="value" style="color: #1E6B3B;">{{ $order->visit_date->translatedFormat('l, d F Y') }}</span><br>
                                <span style="font-size: 10px; color: #5C6B61;">Jam Buka: 09.00 - 17.45 WIB</span>
                            </td>
                        </tr>
                    </table>

                    <span class="label">Daftar Tiket &amp; Fasilitas</span>
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>Jenis Tiket</th>
                                <th style="text-align: center;">Jumlah</th>
                                <th style="text-align: right;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <strong>{{ $item->item_name }}</strong>
                                        @if($item->is_bonus)
                                            <span style="font-size: 9px; color: #1E6B3B;">(BONUS)</span>
                                        @endif
                                        @if($item->fast_lane_qty > 0)
                                            <br><span style="font-size: 9px; color: #1E6B3B;">+ Fast Lane ({{ $item->fast_lane_qty }} tiket)</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center; font-weight: bold;">{{ $item->quantity }}</td>
                                    <td style="text-align: right; font-weight: bold;">Rp {{ number_format($item->lineSubtotal(), 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="total-row">
                                <td colspan="2">Total Pembayaran (Lunas)</td>
                                <td style="text-align: right;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>

                    @if($order->isSchool() && $order->schoolRequest)
                        <div class="school-box">
                            <strong>Rombongan Sekolah: {{ $order->schoolRequest->school_name }}</strong><br>
                            PIC: {{ $order->schoolRequest->pic_name }} ({{ $order->schoolRequest->pic_phone }}) • Total {{ $order->schoolRequest->participant_count }} Peserta
                        </div>
                    @endif
                </td>

                <td class="body-right">
                    <span class="label">Pindai di Gerbang Masuk</span>
                    <div class="qr-box">
                        <img src="{{ $order->qr_data_uri }}" alt="QR code tiket {{ $order->booking_code }}" width="170" height="170">
                    </div>
                    <div style="font-family: monospace; font-size: 12px; font-weight: bold; letter-spacing: 1px;">
                        {{ $order->booking_code }}
                    </div>
                    @if($order->used_at)
                        <div class="used-note">
                            Sudah digunakan pada {{ $order->used_at->translatedFormat('d M Y, H.i') }}
                        </div>
                    @endif
                </td>
            </tr>
        </table>

        <div class="footer">
            <strong>Petunjuk Penggunaan:</strong> Tunjukkan e-ticket ini di gerbang masuk utama The Nice Park Rumpin untuk dipindai petugas dan ditukarkan gelang tanda masuk. Tiket berlaku satu kali pada tanggal kunjungan yang tertera.
        </div>
    </div>
</body>
</html>
