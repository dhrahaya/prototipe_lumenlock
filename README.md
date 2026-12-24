# LumenLock — Platform Jual Foto Aman

Aplikasi web **LumenLock**, platform jual foto (misalnya foto jalanan dan event lari) yang dilindungi dengan enkripsi, tanda tangan digital, dan watermark tak kasat mata.

**Demo prototipe lama (tampilan saja, tanpa server):** https://dhrahaya.github.io/prototipe_lumenlock/

> Proyek UAS mata kuliah **Kriptografi** (3 SKS, Semester 5), Teknik Informatika S1, Universitas Dian Nuswantoro. Repositori ini berisi implementasi awal untuk **Tugas 5 – Laporan Kemajuan Implementasi Awal** (Jalur 2: Implementasi Kriptografi pada Aplikasi).

## Tim LumenLock

| No | Nama | NIM | Peran Utama |
|----|------|-----|-------------|
| 1 | Raffiano Ardian Ariwibowo | A11.2025.16275 | Koordinator, Desain Sistem & DB |
| 2 | Alya Nuha Shabira Faidh | A11.2025.16370 | Antarmuka Web & Uji Ketahanan |
| 3 | Tasya Anugerahening Suhety | A11.2025.16439 | Modul Watermark & pHash |
| 4 | Muhammad Rizky | A11.2025.16271 | Modul Kriptografi & Manajemen Kunci |

## Tentang LumenLock

LumenLock berfokus pada tiga pilar keamanan:

1. Melindungi berkas asli resolusi penuh sebelum dibeli.
2. Membuktikan kepemilikan dan keaslian foto secara matematis.
3. Menelusuri sumber kebocoran dari salinan foto yang disebarkan secara ilegal.

Foto dijual dengan model kepemilikan penuh: setelah transaksi berhasil, foto beserta lisensinya menjadi hak milik pembeli, berstatus "terjual", dan tidak lagi tampil di katalog. Pembayaran dilakukan melalui QRIS.

## Fitur Aplikasi

- **Daftar & Masuk** dengan pilihan peran Pembeli atau Penjual. Akun disimpan di database dan kata sandi di-hash.
- **Hak akses per peran** diperiksa di server.
- **Galeri & katalog** dengan watermark kasat mata (lapisan tampilan), filter kategori, dan pencarian.
- **Detail foto** berisi metadata. Nilai SHA-256 dan pHash belum dihitung.
- **Pembayaran QRIS (simulasi)** dengan kode QR, hitung mundur, dan simulasi callback palsu yang ditolak.
- **Foto Saya & unduhan** untuk pembeli. Token HMAC berbatas waktu masih simulasi.
- **Studio Fotografer** untuk mengunggah foto. File disimpan di server, datanya di database.
- **Kelola Foto & Penjualan** untuk mengedit atau menghapus foto yang belum terjual dan melihat riwayat penjualan.
- **Lacak Kebocoran** (simulasi).
- **Uji Ketahanan** berupa grafik target, bukan hasil pengukuran.

## Peran dan Hak Akses

| Peran | Hak akses |
|-------|-----------|
| **Pembeli** | Melihat katalog, membeli foto, dan mengunduh foto yang sudah dibeli. Tidak dapat mengunggah atau mengedit foto. |
| **Penjual** | Mengunggah foto, mengedit judul, deskripsi, dan harga serta menghapus foto miliknya yang belum terjual, melihat riwayat penjualan, melacak kebocoran, dan menjalankan uji ketahanan. |

## Akun Demo

| Peran | Nama pengguna | Kata sandi |
|-------|---------------|------------|
| Pembeli | `pembeli01` | `pembeli123` |
| Pembeli | `pembeli02` | `pembeli123` |
| Penjual | `raffiano` | `penjual123` |
| Penjual | `alya` | `penjual123` |
| Penjual | `rizky` | `penjual123` |
| Penjual | `tasya` | `penjual123` |

Akun demo terisi otomatis pada halaman Masuk. Akun baru dapat dibuat lewat menu **Daftar**.

## Rencana Kriptografi

| Algoritma | Kegunaan |
|-----------|----------|
| AES-256-GCM | Enkripsi berkas foto asli (envelope encryption: DEK unik per foto, dibungkus Master Key) |
| SHA-256 + Ed25519 | Tanda tangan digital atas hash foto dan metadata fotografer |
| HMAC-SHA256 | Token unduhan berbatas waktu, callback pembayaran QRIS, dan payload ID transaksi pada watermark |
| DWT / DCT | Watermark tak kasat mata berisi ID transaksi pada tiap salinan terjual |
| pHash | Mencocokkan foto bocor yang sudah berubah dimensi ke arsip foto asli |

## Rencana Teknologi

Backend Python (FastAPI/Flask) atau Laravel dengan worker Python, pustaka `cryptography` / PyNaCl, OpenCV, PyWavelets, scipy, dan imagehash, basis data MySQL/PostgreSQL, serta frontend HTML5, Tailwind CSS, dan JavaScript.

## Menjalankan Aplikasi

Aplikasi ini memakai Laravel 12 dan MySQL. Langkah berikut untuk Windows, dari nol.

### 1. Pasang aplikasi (sekali saja)

1. **XAMPP** dengan PHP 8.2 atau lebih baru: https://www.apachefriends.org
2. **Composer**: https://getcomposer.org/download/ (pilih `C:\xampp\php\php.exe` saat diminta)
3. **Git**: https://git-scm.com/downloads

Buka `C:\xampp\php\php.ini`, cari `;extension=zip`, hapus tanda `;`, lalu simpan.

### 2. Siapkan database

Di XAMPP Control Panel, klik **Start** pada **Apache** dan **MySQL**. Buka http://localhost/phpmyadmin dan buat database bernama `lumenlock`.

### 3. Unduh dan pasang proyek

Buka Command Prompt:

```bash
git clone -b add-server+database https://github.com/dhrahaya/prototipe_lumenlock.git
cd prototipe_lumenlock
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
```

`migrate:fresh` menghapus semua data di database, jadi jalankan hanya saat pertama kali atau saat ingin mengulang dari awal.

### 4. Jalankan

```bash
php artisan serve
```

Buka http://127.0.0.1:8000. Untuk menjalankan lagi di lain waktu, cukup Start **MySQL**, masuk ke folder proyek, lalu `php artisan serve`.

Untuk dibuka dari komputer lain di Wi-Fi yang sama, jalankan `php artisan serve --host=0.0.0.0`, lalu buka `http://IP-KOMPUTER-SERVER:8000` (cek IP dengan `ipconfig`).

Koneksi internet diperlukan untuk memuat Tailwind CSS, Chart.js, dan Lucide dari CDN.

## Catatan

- Backend dan database sudah berjalan. Data tersimpan permanen di MySQL.
- File foto disimpan di `public/photos` pada komputer server, belum dienkripsi.
- Enkripsi, tanda tangan, watermark tak kasat mata, dan QRIS masih **simulasi** atau belum aktif. `Crypto.php` dan `OrderController.php` belum dipakai.
- Jangan dipasang di internet publik sebelum pengamanannya selesai.

## Struktur Berkas

```
├── app/
│   ├── Http/            # controller dan middleware peran
│   ├── Models/          # User, Photo, Order
│   └── Services/        # Crypto.php (belum dipakai)
├── database/            # migrasi, seeder, foto contoh
├── public/              # CSS, JavaScript, dan file foto
├── resources/views/     # tampilan Blade
├── routes/web.php       # daftar rute
├── .env.example         # contoh konfigurasi
└── README.md
```