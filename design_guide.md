# Design Guide: The Nice Park Rumpin Ticketing

Panduan visual untuk seluruh tampilan web app (landing page, halaman pelanggan, dan halaman admin). Semua halaman wajib mengikuti dokumen ini supaya tampilannya konsisten.

Referensi visual: screenshot landing page (`127_0_0_1_8000_.png`). Pakai screenshot itu **hanya untuk tata letak dan nuansa**. Teks Inggris, bagian "Agropark", testimoni petani, dan video company story di screenshot adalah sisa template dan tidak dipakai.

---

## 1. Prinsip

1. **Minimalis dan sederhana.** Satu hal utama per section. Kalau sebuah elemen tidak membantu pengunjung memahami atau membeli tiket, hapus.
2. **Tenang.** Banyak ruang kosong, warna sedikit, tanpa efek berlebihan. Foto park adalah elemen yang paling menonjol, bukan dekorasi UI.
3. **Jelas sebelum cantik.** Harga, tanggal, status, dan tombol aksi harus terbaca dalam sekali lihat.
4. **Konsisten.** Satu jenis tombol, satu gaya kartu, satu gaya form di seluruh aplikasi.
5. **Semua teks UI berbahasa Indonesia.** Tidak ada sisa teks Inggris seperti "Explore Our Solutions" atau "Sign in".

---

## 2. Warna

### Palet utama

| Token | Hex | Penggunaan |
|---|---|---|
| `primary` | `#1E6B3B` | Tombol utama, link aktif, judul penting, footer, sidebar admin |
| `secondary` | `#68B647` | Ikon, garis penanda, indikator (sukses, centang). Bukan untuk teks |
| `tertiary` | `#E8F3EC` | Latar section selang-seling, header tabel, badge lembut, hover baris |
| `accent` | `#F7C61E` | **Satu** tombol aksi utama per layar (misalnya "Pesan Tiket"), highlight kecil |

### Turunan dan netral (tambahan seperlunya)

| Token | Hex | Penggunaan |
|---|---|---|
| `primary-dark` | `#154D2A` | Hover tombol primary, footer |
| `accent-dark` | `#E0B010` | Hover tombol accent |
| `ink` | `#1B2A21` | Teks utama |
| `muted` | `#5C6B61` | Teks pendukung, label, placeholder |
| `border` | `#D9E3DC` | Garis kartu, input, pemisah |
| `surface` | `#FFFFFF` | Latar halaman dan kartu |
| `danger` | `#B3261E` | Error, tombol hapus, status ditolak |

### Aturan pemakaian

- **Perbandingan proporsi:** putih/netral sekitar 80%, hijau (`primary`, `tertiary`) sekitar 15%, kuning `accent` maksimal 5%.
- **Teks di atas `primary`** selalu putih. **Teks di atas `accent` dan `secondary`** selalu `ink` (gelap).
- **`secondary` dan `accent` tidak dipakai sebagai warna teks di latar putih** karena kontrasnya terlalu rendah.
- Kuning hanya untuk satu tombol utama per layar. Kalau ada dua tombol kuning di layar yang sama, salah satunya salah.
- Tidak ada warna di luar daftar ini. Jangan menambah biru, ungu, atau oranye.

### Warna status pesanan (satu sumber, dipakai di semua halaman)

| Status | Latar | Teks |
|---|---|---|
| Menunggu persetujuan | `#FFF6D6` | `#7A5C00` |
| Menunggu pembayaran | `#FFF6D6` | `#7A5C00` |
| Disetujui / Lunas | `tertiary` | `primary` |
| Ditolak / Dibatalkan | `#FBE9E7` | `danger` |
| Kedaluwarsa / Sudah digunakan | `#EEF1EF` | `muted` |

---

## 3. Tipografi

| Peran | Font | Bobot |
|---|---|---|
| Judul (h1 sampai h4), angka harga | **Montserrat** | 600, 700 |
| Isi, tombol, form, tabel, navigasi | **Poppins** | 400, 500 |

Muat dari Google Fonts, hanya bobot yang dipakai:

```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
```

### Skala ukuran

| Elemen | Desktop | Mobile | Catatan |
|---|---|---|---|
| Hero h1 | 48px / 1.15 | 32px | Montserrat 700 |
| Judul section (h2) | 32px / 1.2 | 26px | Montserrat 700 |
| Subjudul (h3) | 20px / 1.3 | 18px | Montserrat 600 |
| Isi | 16px / 1.7 | 16px | Poppins 400 |
| Teks kecil, label | 14px / 1.5 | 14px | Poppins 400, warna `muted` |
| Tombol | 15px | 15px | Poppins 500 |

### Aturan teks

- Panjang baris paragraf maksimal sekitar 70 karakter (`max-width: 65ch`).
- Teks rata kiri. Rata tengah hanya untuk judul hero dan judul section singkat.
- Gunakan **sentence case** ("Pilih tiket", bukan "PILIH TIKET" atau "Pilih Tiket Anda Sekarang").
- Tidak memakai huruf kapital semua untuk label.
- Tidak memberi warna atau penekanan pada satu kata di dalam judul.
- Tidak ada label kecil di atas judul section (eyebrow), kecuali benar-benar membawa informasi.
- Tidak ada penomoran dekoratif ("01", "02") kecuali isinya memang urutan langkah.

---

## 4. Layout dan jarak

- **Lebar konten:** maksimal 1120px, rata tengah, padding samping 24px (mobile 16px).
- **Satuan jarak:** kelipatan 4px, dengan 8, 16, 24, 32, 48, 64, 96 sebagai langkah utama.
- **Jarak antar section:** 96px desktop, 64px mobile. Jarak yang lapang adalah ciri utama desain ini.
- **Latar section selang-seling:** putih, lalu `tertiary` sangat lembut atau `#F7FAF8`, lalu putih. Tidak perlu garis pemisah antar section.
- **Grid:** 12 kolom desktop, 1 kolom mobile. Kartu 3 kolom di desktop, 2 di tablet, 1 di mobile.
- **Breakpoint:** 640px, 768px, 1024px, 1280px.

### Radius dan bayangan

| Elemen | Radius |
|---|---|
| Tombol, input, badge | 8px |
| Kartu | 12px |
| Foto besar (hero, section gambar) | 16px |

- Radius **jangan** dibuat penuh (pill, `9999px`) untuk tombol, badge, atau input. Satu-satunya pengecualian adalah avatar atau titik indikator bulat.
- **Bayangan:** hampir tidak ada. Kartu cukup memakai garis `1px solid border`. Bayangan hanya untuk dropdown dan modal (`0 8px 24px rgba(0,0,0,0.08)`).

---

## 5. Komponen

### Tombol

| Varian | Tampilan | Dipakai untuk |
|---|---|---|
| Utama | Latar `accent`, teks `ink` | Satu aksi utama per layar (Pesan tiket, Bayar sekarang) |
| Primer | Latar `primary`, teks putih | Aksi penting lainnya (Simpan, Kirim pengajuan) |
| Sekunder | Latar putih, border `primary`, teks `primary` | Aksi pendukung (Lihat detail, Batal) |
| Bahaya | Latar `danger`, teks putih | Hapus, tolak |

- Tinggi 44px, padding horizontal 20px, radius 8px.
- Hover: ganti ke warna `-dark`. Tidak ada animasi gerak atau skala.
- Teks tombol berupa kata kerja yang jelas ("Simpan perubahan", "Bayar sekarang"), tanpa panah (`→`) dan tanpa kata "Submit".
- Fokus keyboard: `outline: 2px solid primary; outline-offset: 2px`.

### Kartu

- Latar putih, `border: 1px solid border`, radius 12px, padding 24px.
- Tanpa bayangan dan tanpa gradien. Hover cukup mengubah warna border ke `primary`.
- Kartu tiket menampilkan: nama, harga (Montserrat 700, 24px), 3 poin singkat, satu tombol.
- Kartu paket sekolah memakai struktur yang sama dengan kartu tiket. Pembedanya hanya teks harga ("per peserta") dan tombolnya ("Ajukan paket").

### Navbar

- Latar putih, tinggi 72px, garis bawah `1px border`. Tidak mengambang dan tidak transparan.
- Kiri: logo dan nama. Tengah: tautan (Beranda, Tentang, Wahana, Tiket, Info). Kanan: Masuk (tombol sekunder) dan Daftar (tombol primer).
- Setelah login: nama pengguna dengan menu (Pesanan saya, Pengajuan saya, Keluar).
- Mobile: tautan masuk ke menu hamburger.

### Form

- Label di atas input, 14px, Poppins 500. Input tinggi 44px, border `border`, radius 8px.
- Fokus: border `primary` dan outline 2px `tertiary`.
- **Pesan error tampil di bawah field terkait**, berwarna `danger`, berisi penjelasan yang spesifik ("Tanggal kunjungan minimal 3 hari dari hari ini"). Tidak boleh hanya "Input tidak valid".
- Stepper jumlah tiket: tombol kotak 40px (`-` dan `+`), angka di tengah, radius 8px.
- Area upload file: kotak dengan border putus-putus `border`, teks petunjuk format dan ukuran maksimal.

### Badge status

- Label teks kecil 13px, padding 4px 10px, radius 6px (bukan pill), warna sesuai tabel status di atas.
- Dibuat sebagai satu komponen atau accessor di model, dipakai di riwayat pelanggan, detail pesanan, dan tabel admin.

### Tabel (admin dan riwayat)

- Header latar `tertiary`, teks `primary`, 14px, Poppins 500.
- Baris dipisah garis `border`. Hover baris `#F7FAF8`.
- Kolom angka rata kanan, format `Rp 50.000`. Tabel yang lebar boleh di-scroll horizontal di mobile.
- Pagination sederhana di bawah tabel, 10 sampai 15 baris per halaman.

### Notifikasi (SweetAlert2)

- Dipakai untuk: konfirmasi hapus, pesan sukses, dan pesan gagal yang bersifat global.
- Warna tombol konfirmasi `primary`, tombol batal sekunder, tombol hapus `danger`. Radius mengikuti 8px.
- Error validasi form **tidak** memakai SweetAlert, melainkan pesan inline di bawah field.
- Judul dan isi singkat, satu kalimat. Contoh: "Pengajuan terkirim. Admin akan meninjau dalam 1 sampai 2 hari kerja."

### Ikon

- Satu set saja: **Lucide** atau **Bootstrap Icons**, gaya garis, ukuran 20px, warna `primary` atau `muted`.
- Tidak memakai emoji sebagai ikon.

---

## 6. Tata letak per halaman

### Landing page (urutan section)

1. **Navbar**
2. **Hero:** foto park (radius 16px) dengan overlay hitam solid transparan 35 sampai 45% supaya teks putih terbaca. Judul, satu kalimat penjelas, tombol utama "Pesan tiket" (kuning) dan tombol sekunder "Paket sekolah".
3. **Tentang park:** foto di kiri, teks di kanan. Satu judul, satu paragraf pendek.
4. **Pilih tiket:** dua kartu sejajar (Tiket umum, Paket sekolah). Harga tiket diambil dari database.
5. **Wahana:** baris foto dan teks bergantian atau grid kartu foto. Nama wahana dan satu kalimat.
6. **Info kunjungan:** tiga kartu (Jam buka, Lokasi, Ketentuan) di latar `tertiary` lembut.
7. **FAQ** (opsional): accordion sederhana.
8. **Footer:** latar `primary-dark`, teks putih. Kontak, alamat, jam buka, tautan.

Bagian yang dihapus dari referensi: testimoni, "Where Agricultural Science Meets Nature's Bounty", video company story, dan CTA "Ready to Cultivate".

### Halaman pesan tiket

- Dua kolom di desktop: kiri form (tanggal, stepper jumlah per jenis tiket, stepper fast lane), kanan kartu ringkasan harga yang tetap terlihat saat scroll (sticky).
- Total di ringkasan berlabel "Estimasi". Total final dari server ditampilkan di halaman checkout.

### Halaman pengajuan sekolah

- Satu kolom, lebar maksimal 720px, dibagi tiga kelompok: Data sekolah, Surat pengajuan, Daftar peserta. Tiap kelompok dipisah jarak 32px dan judul kecil.
- Tombol "Unduh template" berada tepat di atas area upload peserta.
- Pratinjau peserta berupa tabel, dengan baris bermasalah diberi latar `#FBE9E7` dan keterangan alasan.

### Riwayat dan detail pesanan

- Daftar berupa tabel atau kartu satu kolom: kode booking, tanggal kunjungan, total, badge status, tombol "Lihat detail".
- Halaman detail menampilkan rincian item, add-on, diskon, total, dan status pembayaran. Tombol "Bayar sekarang" muncul hanya saat status menunggu pembayaran.

### E-ticket

- Kartu putih dengan border, lebar sekitar 420px, rata tengah. Isi: nama park, kode booking, tanggal kunjungan, rincian tiket, dan QR code.
- Satu warna tegas: header kartu `primary` dengan teks putih. Tidak ada ornamen.

### Admin

- Sidebar kiri lebar 240px, latar `primary`, tautan putih, item aktif memakai latar `primary-dark`.
- Area konten latar `#F7FAF8`, kartu dan tabel putih.
- Dashboard: empat kartu angka (pesanan hari ini, pendapatan, pengajuan menunggu, pembayaran pending). Angka memakai Montserrat 700 dan label kecil di bawahnya. Tanpa grafik berlebihan.
- Halaman tinjau pengajuan: data sekolah di atas, tabel peserta di tengah, tombol "Setujui" (primer) dan "Tolak" (bahaya, dengan kolom alasan) di bawah.

---

## 7. Foto dan gambar

- Pakai foto asli park (wahana, area bermain, mini zoo). Tidak memakai ilustrasi AI, stok generik, atau gambar 3D.
- Rasio konsisten: hero 16:9, kartu 4:3, foto section 4:5 atau 3:2.
- Radius 16px untuk foto besar, 12px untuk foto di dalam kartu.
- Selalu isi atribut `alt` yang menjelaskan isi gambar. Kompres gambar (maksimal sekitar 300 KB per foto) dan beri `loading="lazy"` kecuali hero.

---

## 8. Motion

- Hampir tidak ada animasi. Hover cukup mengubah warna dalam 150ms.
- Tidak ada efek fade-and-slide saat scroll, tidak ada kartu yang naik saat hover, tidak ada animasi pada setiap section.
- Boleh ada gerak yang menjawab aksi pengguna: accordion FAQ terbuka, modal muncul, tombol bayar menampilkan status memuat.
- Hormati `prefers-reduced-motion`.

---

## 9. Daftar larangan (agar tidak terlihat seperti template AI)

- **Gradien.** Tidak ada gradien di tombol, kartu, latar, atau teks. Semua warna solid.
- **Tombol bentuk pil.** Radius tombol, badge, dan input maksimal 8px.
- **Bayangan lembut di setiap kartu.** Pakai garis tipis.
- **Ikon dalam kotak berwarna di atas setiap kartu.** Ikon boleh ada, tanpa wadah dekoratif.
- **Label kecil huruf kapital** di atas judul, dan penomoran dekoratif ("01").
- **Panah `→` di akhir tombol dan tautan.**
- **Satu kata di judul diberi warna atau cetak miring berbeda.**
- **Teks tiruan** seperti "Lorem ipsum", angka statistik karangan, dan testimoni palsu.
- **Hero berisi angka besar dengan tiga statistik** kalau datanya tidak nyata.
- **Warna di luar palet** dan lebih dari dua font.
- **Teks putih di atas foto tanpa overlay.** Pada referensi, judul hero kurang terbaca karena foto langit dan air terlalu terang, jadi overlay wajib.

---

## 10. Aksesibilitas dan responsif

- Kontras teks minimal 4,5:1. Teks `ink` di latar putih dan teks putih di `primary` memenuhi syarat.
- Setiap elemen interaktif punya status fokus yang terlihat.
- Area sentuh minimal 44x44px.
- Form: setiap input punya `<label>`, error dikaitkan lewat `aria-describedby`.
- Uji tampilan di lebar 360px, 768px, dan 1280px sebelum menandai halaman selesai.

---

## 11. Implementasi di Laravel (Blade)

### CSS variables (taruh di `resources/css/app.css` atau layout)

```css
:root {
  --primary: #1E6B3B;
  --primary-dark: #154D2A;
  --secondary: #68B647;
  --tertiary: #E8F3EC;
  --accent: #F7C61E;
  --accent-dark: #E0B010;
  --ink: #1B2A21;
  --muted: #5C6B61;
  --border: #D9E3DC;
  --surface: #FFFFFF;
  --danger: #B3261E;

  --radius-sm: 8px;
  --radius-md: 12px;
  --radius-lg: 16px;

  --font-heading: 'Montserrat', sans-serif;
  --font-body: 'Poppins', sans-serif;
}

body { font-family: var(--font-body); color: var(--ink); background: var(--surface); }
h1, h2, h3, h4 { font-family: var(--font-heading); }
```

### Kalau memakai Tailwind (`tailwind.config.js`)

```js
theme: {
  extend: {
    colors: {
      primary: { DEFAULT: '#1E6B3B', dark: '#154D2A' },
      secondary: '#68B647',
      tertiary: '#E8F3EC',
      accent: { DEFAULT: '#F7C61E', dark: '#E0B010' },
      ink: '#1B2A21',
      muted: '#5C6B61',
      line: '#D9E3DC',
      danger: '#B3261E',
    },
    fontFamily: {
      heading: ['Montserrat', 'sans-serif'],
      body: ['Poppins', 'sans-serif'],
    },
    borderRadius: { sm: '8px', md: '12px', lg: '16px' },
  },
},
```

### Aturan kode tampilan

- Semua halaman pelanggan memakai `layouts/app.blade.php`, semua halaman admin memakai `layouts/admin.blade.php`. Navbar, footer, dan pemanggilan font hanya ditulis di layout.
- Warna **tidak boleh ditulis langsung** (`#1E6B3B`) di Blade atau CSS halaman. Gunakan variabel atau kelas dari token di atas.
- Pesan flash (sukses/gagal) ditampilkan lewat satu skrip SweetAlert di layout, bukan di tiap halaman.
- Badge status dibuat sekali (accessor di model atau komponen Blade `<x-status-badge>`) dan dipakai di semua tempat.
- Form create dan edit memakai satu `_form.blade.php`.

---

## 12. Checklist sebelum menandai halaman selesai

- [ ] Hanya memakai warna dan font dari panduan ini
- [ ] Tidak ada gradien, tombol pil, atau bayangan berlebihan
- [ ] Hanya satu tombol kuning per layar
- [ ] Semua teks UI berbahasa Indonesia dan memakai sentence case
- [ ] Error validasi tampil inline dan spesifik
- [ ] Tampilan rapi di lebar 360px dan 1280px
- [ ] Gambar punya `alt` dan sudah dikompres
- [ ] Fokus keyboard terlihat di semua elemen interaktif