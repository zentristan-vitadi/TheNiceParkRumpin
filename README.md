<p align="center">
  <img src="public/assets/logo-niceparkrumpin.png" alt="Logo The Nice Park Rumpin" width="160">
</p>

<h1 align="center">The Nice Park Rumpin - Web App Ticketing & Gate Management System</h1>

<p align="center">
  Sistem e-ticketing dan manajemen operasional gerbang resmi untuk <strong>The Nice Park Rumpin</strong><br>
  (Playground & Mini Zoo Edukatif Keluarga di Rumpin, Kabupaten Bogor, Jawa Barat).
</p>

Sistem e-ticketing dan manajemen operasional gerbang resmi untuk **The Nice Park Rumpin** (Playground & Mini Zoo Edukatif Keluarga di Rumpin, Kabupaten Bogor, Jawa Barat).

Aplikasi ini dibangun menggunakan **Laravel 12 (PHP 8.5)**, Blade Components, Alpine.js, Tailwind CSS, SQLite, dan Pest PHP, dengan arsitektur dual-track ticketing (Tiket Umum & Paket Rombongan Sekolah), integrasi payment gateway Midtrans Snap Sandbox, validasi gerbang masuk digital, dan laporan keuangan eksekutif.

---

## 🌟 Fitur Utama

### 1. Pelanggan (Customer)
- **Katalog Tiket & Fasilitas**:
  - `Tiket Dewasa`: Rp 30.000 / orang
  - `Tiket Anak`: Rp 20.000 / orang
  - `Tiket Terusan VIP`: Rp 60.000 / orang
  - Add-on `Akses Fast Lane`: Rp 25.000 / tiket
  - Batas pemesanan tiket umum: 1 hingga 20 tiket per pesanan (di atas 20 tiket diarahkan ke Paket Sekolah).
- **Kalkulasi Anti-Tampering & Promo Diskon Otomatis**:
  - Seluruh perhitungan nominal terjadi di server melalui `OrderCalculationService`.
  - Diskon otomatis: Persentase (%), Potongan Tetap (Rp), dan *Buy X Get Y* (tiket bonus otomatis dicatat gratis).
- **Pengajuan Paket Rombongan Sekolah**:
  - Unggah surat permohonan resmi berkop sekolah (disimpan di private storage).
  - Unggah berkas daftar peserta (.xlsx/.csv) dengan validasi otomatis (nama, peran Siswa/Guru/Pendamping, deteksi duplikasi nama, dan kuota minimal).
  - Unduh template CSV peserta (`/school-requests/template`) dan live preview peserta via AJAX.
  - Alur persetujuan admin/staf sebelum tagihan pembayaran diterbitkan.
- **Pembayaran Midtrans Snap**:
  - Dukungan QRIS, GoPay, ShopeePay, Virtual Account (BCA, BNI, BRI, Mandiri), dan Kartu Kredit.
  - Hitung mundur batas waktu pembayaran (60 menit untuk tiket umum, 24 jam untuk paket sekolah).
  - Mode simulasi pembayaran cepat sandbox untuk pengujian lokal instan.
- **E-Ticket Resmi (Boarding Pass)**:
  - Tampilan tiket digital responsif dengan QR Code dan Code128 Barcode vektor (SVG tanpa library eksternal).
  - Halaman cetak / simpan PDF siap cetak ukuran A4 portrait (`/orders/{order}/ticket/print`).

### 2. Staf Operasional (Staff)
- **Operasional Gerbang Masuk (Turnstile)**:
  - Input scanner cepat untuk barcode gun fisik atau ketik kode booking (`NPR-YYYYMMDD-XXXXXX`).
  - Indikator keabsahan real-time:
    - *Tiket Belum Lunas*: Akses gerbang ditolak.
    - *Tiket Sudah Digunakan*: Peringatan cegah tiket ganda (*anti-double entry*) dengan catatan waktu check-in.
    - *Tiket Valid*: Aksi check-in satu klik yang mencatat `used_at = now()`.
  - Panduan penyerahan gelang tanda masuk (jumlah gelang reguler dan gelang Fast Lane warna emas).
  - Manifest rombongan sekolah dan ekspor CSV manifest untuk absensi lapangan.
- **Tinjauan Pengajuan Rombongan Sekolah**:
  - Meninjau berkas surat permohonan dan daftar peserta.
  - Opsi *Setujui* (otomatis menerbitkan tagihan pesanan) atau *Tolak* (wajib menyertakan alasan penolakan min. 10 karakter).

### 3. Pengelola (Admin)
- **Dashboard Analitik**:
  - Pendapatan bulan berjalan, pesanan hari ini, tiket divalidasi masuk hari ini, dan antrean pengajuan sekolah.
  - Tabel 5 pesanan terbaru dan 5 pengajuan sekolah terbaru.
- **CRUD Master Data**:
  - Manajemen Tiket & Status Aktif/Nonaktif.
  - Manajemen Fasilitas Park & Wahana (dengan upload foto fasilitas).
  - Manajemen Paket Edukasi Sekolah (kuota min peserta, harga, fasilitas termasuk).
  - Manajemen Diskon & Promo Interaktif (Persen, Fixed, Buy X Get Y).
  - Manajemen Akun Staf (dengan proteksi akun admin terakhir & pencegahan hapus akun sendiri).
- **Laporan Keuangan Bulanan**:
  - Akses terlindungi khusus Admin (`role:admin`).
  - Dihitung akurat berdasarkan waktu pembayaran riil (`paid_at`).
  - Filter Bulan (1-12) dan Tahun.
  - Metrik: Pendapatan bersih, subtotal kotor, potongan diskon, tiket berbayar vs tiket gratis, dan kontribusi Fast Lane.
  - Rekapitulasi penjualan per jenis tiket/paket.
  - Ekspor laporan ke CSV resmi dengan UTF-8 BOM (`/admin/reports/export`).

---

## 🔑 Akun Default Pengujian

Database seeder telah menyiapkan akun bawaan untuk pengujian:

| Peran | Email | Password | Hak Akses |
|---|---|---|---|
| **Admin** | `admin@theniceparkrumpin.com` | `password` | Master Data, Operasional, Laporan Keuangan |
| **Staf** | `staf@theniceparkrumpin.com` | `password` | Operasional Gerbang, Tinjauan Pengajuan Sekolah |
| **Pelanggan** | `pelanggan@theniceparkrumpin.com` | `password` | Pemesanan Tiket, E-Ticket, Pengajuan Rombongan |

---

## 🚀 Panduan Instalasi & Menjalankan

### Persyaratan Sistem
- PHP >= 8.3 (Disarankan PHP 8.4 / 8.5)
- Composer
- Node.js & NPM
- Ekstensi PHP: `pdo_sqlite`, `zip`, `simplexml`, `mbstring`, `fileinfo`

### Langkah-Langkah

1. **Clone & Masuk ke Direktori Proyek**:
   ```bash
   cd TheNiceParkRumpin-Web
   ```

2. **Pasang Dependensi PHP**:
   ```bash
   composer install
   ```

3. **Konfigurasi Lingkungan (`.env`)**:
   Salin `.env.example` jika file `.env` belum ada:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Pastikan konfigurasi database dan Midtrans terpasang:
   ```env
   DB_CONNECTION=sqlite
   MIDTRANS_SERVER_KEY=SB-Mid-server-sandbox-test-key
   MIDTRANS_CLIENT_KEY=SB-Mid-client-sandbox-test-key
   MIDTRANS_IS_PRODUCTION=false
   ```

4. **Jalankan Migrasi Database & Seeder**:
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Pasang & Bangun Aset Frontend**:
   ```bash
   npm install
   npm run build
   ```

6. **Jalankan Server Pengembangan**:
   ```bash
   php artisan serve
   ```
   Buka peramban di `http://127.0.0.1:8000`.

---

## 🧪 Pengujian Otomatis (Automated Tests)

Aplikasi memiliki **81 pengujian otomatis (301 assertions)** yang mencakup seluruh alur bisnis menggunakan **Pest PHP**:

```bash
# Menjalankan seluruh test suite
php artisan test

# Menjalankan grup pengujian tertentu
php artisan test --filter=GeneralOrderBookingTest
php artisan test --filter=SchoolRequestWorkflowTest
php artisan test --filter=PaymentAndETicketTest
php artisan test --filter=GateOperationsTest
php artisan test --filter=FinancialReportsAndDashboardTest
```

### Standar Format Kode (Laravel Pint)
Kode diformat rapi sesuai standar resmi Laravel Pint:
```bash
vendor/bin/pint --format agent
```

---

## 🏛️ Struktur Arsitektur Utama

- `app/Enums/`: `UserRole`, `OrderStatus`, `SchoolRequestStatus`, `DiscountType`.
- `app/Services/`:
  - `OrderCalculationService.php`: Logika perhitungan harga, anti-tampering, diskon otomatis, dan generator kode booking.
  - `ParticipantFileService.php`: Parser file Excel (.xlsx) dan CSV (.csv) peserta rombongan dengan validasi baris & ekspor CSV.
  - `MidtransService.php`: Integrasi Midtrans Snap API, verifikasi signature key SHA-512, penanganan notifikasi idempoten, dan simulator sandbox.
  - `BarcodeService.php`: Generator Code128 Barcode dan QR Code vektor SVG mandiri.
- `app/Http/Controllers/`:
  - `HomeController.php`: Landing page dinamis.
  - `TicketController.php`: Katalog & detail tiket publik.
  - `SchoolPackageController.php`: Detail paket sekolah publik.
  - `OrderController.php`: Pemesanan umum, checkout Snap, e-ticket, dan print view.
  - `SchoolRequestController.php`: Alur pengajuan rombongan sekolah pelanggan.
  - `MidtransWebhookController.php`: Endpoint webhook notifikasi Midtrans.
  - `Admin/`: Dashboard, Master Data CRUD, Operasional Gerbang (`markUsed`), Tinjauan Sekolah, dan Laporan Keuangan.
- `storage/app/private/school-letters/`: Direktori penyimpanan dokumen surat resmi sekolah yang terlindungi.

---

&copy; 2026 The Nice Park Rumpin. Seluruh hak cipta dilindungi.
