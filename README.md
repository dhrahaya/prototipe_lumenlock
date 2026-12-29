# LumenLock (Tugas 6)

1. `composer install` (bila belum ada folder vendor). Aktifkan `gd` dan `sodium` di php.ini; set upload_max_filesize=32M, post_max_size=40M, memory_limit=512M.
2. `.env`: DB_CONNECTION=mysql, DB_DATABASE=lumenlock, DB_USERNAME=root, APP_KEY, dan LUMEN_KEY (`php -r "echo base64_encode(random_bytes(32));"`).
3. `php artisan optimize:clear && php artisan migrate:fresh --seed && php artisan serve`

Akun: pembeli01, pembeli02 (pembeli123); raffiano, alya, rizky, tasya (penjual123).

## Kriptografi
SHA-256, AES-256-GCM (DEK per foto, dibungkus KEK), Ed25519, HMAC-SHA256 (callback QRIS dan tautan unduh), watermark DCT, pHash.
Uji: `php tests/crypto_check.php`

## Batasan
QRIS disimulasikan. Watermark DCT (tanpa DWT) tidak tahan crop. Grafik uji ketahanan adalah target. Kehilangan LUMEN_KEY membuat foto tidak bisa dibuka.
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

| Fitur | Status | Keterangan |
|-------|--------|------------|
| **Daftar & Masuk** | Aktif | Pilihan peran Pembeli/Penjual, disimpan di MySQL dengan kata sandi di-hash (`bcrypt`). |
| **Hak akses per peran (RBAC)** | Aktif | Diperiksa di server lewat middleware `role:pembeli` dan `role:penjual`. |
| **Galeri & katalog** | Aktif | Menampilkan foto berstatus `tersedia`, watermark kasat mata (CSS overlay), filter kategori (`Lari`, `Model`, `Jalanan`, `Alam`), dan pencarian judul/fotografer. |
| **Detail foto** | Sebagian | Metadata tersimpan di database. Nilai `SHA-256` dan `pHash` belum dihitung (`-`). |
| **Studio Fotografer (Unggah)** | Aktif | Validasi JPG/PNG maks 8 MB, harga Rp 10.000–Rp 100.000.000. File disimpan di `public/photos` (belum dienkripsi). |
| **Kelola Foto & Penjualan** | Aktif | Edit judul/deskripsi/harga atau hapus foto milik sendiri yang belum terjual, serta melihat riwayat penjualan. |
| **Pembayaran QRIS** | Simulasi | Menampilkan kode QR, hitung mundur 5 menit, dan simulasi callback palsu yang ditolak di frontend. Transaksi pembelian (`POST /beli/{photo}`) disimpan ke database tanpa verifikasi HMAC server. |
| **Foto Saya & unduhan** | Sebagian | Hanya pembeli pemilik foto yang dapat mengunduh (`GET /unduh/{photo}`). Token HMAC berbatas waktu masih simulasi (`demo`). |
| **Lacak Kebocoran** | Simulasi | Ekstraksi watermark dan verifikasi tanda tangan masih simulasi di frontend. |
| **Uji Ketahanan** | Simulasi | Menampilkan grafik target (Chart.js), bukan hasil pengukuran eksperimen. |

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

Akun demo terisi otomatis pada halaman Masuk (`pembeli01` untuk Pembeli, `raffiano` untuk Penjual). Akun baru dapat dibuat lewat menu **Daftar**.

## Rute Aplikasi (`routes/web.php`)

| Akses | Metode & Rute | Keterangan |
|-------|---------------|------------|
| Tamu | `GET /` | Halaman Masuk & Daftar |
| Tamu | `POST /login`, `POST /register` | Autentikasi dan registrasi akun |
| Login | `GET /home` | Redirect otomatis sesuai peran |
| Login | `GET /state` | Data awal (user, foto, transaksi) dalam JSON |
| Login | `POST /logout` | Keluar dan hapus sesi |
| Pembeli | `GET /pembeli` | Halaman utama Pembeli |
| Pembeli | `POST /beli/{photo}` | Tandai foto terjual ke pembeli |
| Pembeli | `GET /unduh/{photo}` | Unduh file foto milik pembeli |
| Penjual | `GET /penjual` | Halaman utama Penjual |
| Penjual | `POST /foto` | Unggah foto baru |
| Penjual | `PUT /foto/{photo}` | Ubah judul, deskripsi, atau harga (belum terjual) |
| Penjual | `DELETE /foto/{photo}` | Hapus foto (belum terjual) |

## Rencana Kriptografi

| Algoritma | Kegunaan |
|-----------|----------|
| AES-256-GCM | Enkripsi berkas foto asli (envelope encryption: DEK unik per foto, dibungkus Master Key) |
| SHA-256 + Ed25519 | Tanda tangan digital atas hash foto dan metadata fotografer |
| HMAC-SHA256 | Token unduhan berbatas waktu, callback pembayaran QRIS, dan payload ID transaksi pada watermark |
| DWT / DCT | Watermark tak kasat mata berisi ID transaksi pada tiap salinan terjual |
| pHash | Mencocokkan foto bocor yang sudah berubah dimensi ke arsip foto asli |

### Draf Helper Kriptografi (`app/Services/Crypto.php`)

Modul ini **belum dihubungkan** ke alur aplikasi, tetapi sudah memuat fungsi dasar berikut (kunci utama dibaca dari `config('app.kek')` atau `LUMEN_KEK` di `.env`, berupa base64 sepanjang 32 byte):

- `seal($data, $key = null)` — Enkripsi AES-256-GCM dengan format keluaran `IV (12 byte) | tag (16 byte) | ciphertext`.
- `open($blob, $key = null)` — Dekripsi AES-256-GCM dan validasi tag autentikasi (mengembalikan HTTP `422` bila data berubah atau kunci salah).
- `payload($orderId)` — Membentuk payload 26 byte berisi ID transaksi (`LL` + 8 digit) dan 16 karakter hex awal `HMAC-SHA256` menggunakan `LUMEN_KEK`.
- `embed($bytes, $orderId)` & `extract($bytes)` — Menyisipkan/mengekstrak 208 bit payload pada *least significant bit* (LSB) kanal biru. Bersifat sementara dan hanya bertahan pada PNG utuh (belum tahan kompresi seperti DWT/DCT).
- `dhash($bytes)` — Menghitung *difference hash* 64-bit dari citra grayscale ukuran `9×8`.

## Teknologi

- **Saat ini digunakan:** Laravel 12 (PHP 8.2+), MySQL, Blade templates, JavaScript (Fetch API), serta Tailwind CSS, Chart.js, dan Lucide dari CDN. File `index.html` disimpan sebagai prototipe statis lama.
- **Rencana integrasi kriptografi lanjutan:** OpenSSL PHP atau worker Python (`cryptography` / PyNaCl, OpenCV, PyWavelets, `scipy`, `imagehash`) untuk AES-256-GCM, Ed25519, watermark DWT/DCT, dan pHash penuh.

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
git clone https://github.com/dhrahaya/prototipe_lumenlock.git
cd prototipe_lumenlock
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
```

`migrate:fresh --seed` menghapus semua data di database lalu mengisi akun demo serta menyalin 5 foto contoh dari `database/seeders/photos` ke `public/photos` (ditambah `bunga.jpg` yang sudah tersedia di `public/photos`). Jalankan hanya saat pertama kali atau saat ingin mengulang dari awal.

### 4. Jalankan

```bash
php artisan serve
```

Buka http://127.0.0.1:8000. Untuk menjalankan lagi di lain waktu, cukup Start **MySQL**, masuk ke folder proyek, lalu `php artisan serve`.

Untuk dibuka dari komputer lain di Wi-Fi yang sama, jalankan `php artisan serve --host=0.0.0.0`, lalu buka `http://IP-KOMPUTER-SERVER:8000` (cek IP dengan `ipconfig`).

Koneksi internet diperlukan untuk memuat Tailwind CSS, Chart.js, dan Lucide dari CDN.

## Catatan

- Branch `add-server+database` sudah digabung ke `main`. Backend dan database MySQL sudah berjalan permanen.
- File foto disimpan di `public/photos` pada komputer server dan **belum dienkripsi** saat unggah.
- `app/Services/Crypto.php` sudah berisi draf helper `AES-256-GCM` (`seal`/`open`, memakai `LUMEN_KEK`), payload `HMAC-SHA256`, watermark **LSB** (PNG kanal biru, bukan DWT/DCT), dan `dhash`, tetapi **belum dipakai**.
- `app/Http/Controllers/OrderController.php` dan model `Order` sudah dibuat sebagai draf alur QRIS ber-HMAC dan unduhan ter-watermark, tetapi **belum didaftarkan di `routes/web.php`** (tabel `orders` juga belum dibuat di migrasi).
- Enkripsi, tanda tangan Ed25519, watermark tak kasat mata DWT/DCT, pHash, dan verifikasi callback QRIS masih **simulasi** atau belum aktif.
- Jangan dipasang di internet publik sebelum pengamanannya selesai.

## Struktur Berkas

```
├── app/
│   ├── Http/
│   │   ├── Controllers/     # AuthController, PageController, PhotoController, OrderController (belum dipakai)
│   │   └── Middleware/      # Role (pembatasan hak akses pembeli/penjual)
│   ├── Models/              # User, Photo, Order (belum dipakai)
│   └── Services/            # Crypto.php (belum dipakai)
├── database/
│   ├── migrations/          # skema tabel bawaan Laravel + migrasi LumenLock (users, photos)
│   └── seeders/             # DatabaseSeeder.php dan foto contoh
├── public/
│   ├── css/                 # app.css
│   ├── js/                  # api.js, auth.js, bind.js, core.js, pembeli.js, penjual.js
│   └── photos/              # penyimpanan file foto
├── resources/views/         # tampilan Blade (auth, pembeli, penjual, components, pages)
├── routes/web.php           # daftar rute aplikasi
├── index.html               # prototipe statis lama (tanpa server)
├── .env.example             # contoh konfigurasi (MySQL database: lumenlock)
└── README.md
```
