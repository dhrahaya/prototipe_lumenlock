# LumenLock

Platform jual foto dengan perlindungan kriptografi. Proyek UAS Kriptografi (Tugas 6), dibuat untuk demo lokal dan belum untuk produksi.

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

## Kriptografi

| Komponen | Melindungi | Lokasi |
|---|---|---|
| Hash kata sandi (bcrypt) | Kata sandi tidak disimpan asli | `app/Models/User.php` |
| AES-256-GCM (DEK per foto, dibungkus KEK) | Foto asli di server; perubahan terdeteksi | `Crypto.php`, `Photo.php` |
| SHA-256 + Ed25519 | Keaslian berkas foto | `Photo.php`, `User.php` |
| HMAC-SHA256 | Callback QRIS dan tautan unduh (180 detik) | `OrderController.php`, `PageController.php` |
| Watermark DCT (QIM) | Melacak pembeli sumber kebocoran | `app/Services/Crypto.php` |
| pHash 64-bit | Mengenali foto yang mirip (jarak Hamming ≤ 12) | `app/Services/Crypto.php` |

Semua kunci diturunkan dari `LUMEN_KEY` (HKDF), kecuali tautan unduh yang memakai `APP_KEY`.

## Menjalankan

Butuh XAMPP (PHP 8.2+), Composer, dan Git. Di `php.ini` aktifkan `zip`, `gd`, `sodium`, lalu set `memory_limit=512M`, `upload_max_filesize=32M`, `post_max_size=40M`.

Nyalakan MySQL dan buat database `lumenlock`, lalu:

```bash
git clone https://github.com/dhrahaya/prototipe_lumenlock.git
cd prototipe_lumenlock
composer install
copy .env.example .env
php artisan key:generate
php -r "echo base64_encode(random_bytes(32));"
```

Di `.env`, atur `DB_CONNECTION=mysql`, `DB_DATABASE=lumenlock`, `DB_USERNAME=root`, dan isi `LUMEN_KEY` dengan keluaran perintah terakhir. Kemudian:

```bash
php artisan migrate:fresh --seed
php artisan serve
```

Buka http://127.0.0.1:8000. `migrate:fresh` menghapus semua data. Jangan ganti `LUMEN_KEY` setelah seeding dan jangan commit `.env`.

## Akun demo

| Peran | Nama pengguna | Kata sandi |
|---|---|---|
| Pembeli | `pembeli01`, `pembeli02` | `pembeli123` |
| Penjual | `raffiano`, `alya`, `rizky`, `tasya` | `penjual123` |

## Alur

1. Penjual mengunggah JPG/PNG (maks 8 MB, 4000×4000): berkas di-hash, ditandatangani, lalu dienkripsi ke `storage/app/vault`. Pratinjau kecil disimpan di `public/previews`.
2. Pembeli membuat pesanan `pending` (berlaku 5 menit). Simulator bank mengirim callback ber-HMAC, dan server memverifikasinya sebelum status `paid`.
3. Saat diunduh, foto didekripsi, diverifikasi, diberi watermark pembeli, dan dikirim sebagai PNG.
4. Penjual mengunggah foto yang dicurigai bocor di menu Lacak Kebocoran.

## Rute penting

| Akses | Rute |
|---|---|
| Pembeli | `GET /pembeli`, `POST /beli/{photo}`, `POST /simulator/{order}`, `GET /unduh/{photo}` |
| Penjual | `GET /penjual`, `POST /foto`, `PUT /foto/{photo}`, `DELETE /foto/{photo}`, `POST /lacak` |
| Publik (diverifikasi HMAC) | `POST /qris/callback` |

## Pengujian

`php tests/crypto_check.php` menguji fungsi kriptografi saja (bukan alur aplikasi). Hasil pada 6 foto contoh:

| Uji | Hasil |
|---|---|
| AES-GCM (normal, kunci salah, data diubah), Ed25519 | Lulus |
| Watermark: PNG utuh, JPEG 90, JPEG 70 | 6/6 |
| Watermark: JPEG 50 | 5/6 |
| Watermark: resize 50% | 1/6 |
| Watermark: crop 10% | 0/6 |

## Keterbatasan

- Watermark hanya DCT (rencana awal DWT/DCT), lemah terhadap resize dan crop.
- QRIS disimulasikan, tidak terhubung ke penyedia pembayaran.
- Kunci privat Ed25519 penjual disimpan terenkripsi di server, bukan di perangkat penjual.
- Grafik uji ketahanan adalah target, bukan hasil pengukuran. Badge “Ed25519 Verified” di halaman detail masih teks tetap.
- Pesanan kedaluwarsa tetap berstatus `pending` di database.
- Foto contoh di `database/seeders` tidak terenkripsi.
- Alur aplikasi lengkap perlu diuji manual sebelum demo.

## Teknologi

Laravel 12, MySQL, Blade, JavaScript, GD, OpenSSL, sodium, serta Tailwind CSS, Chart.js, dan Lucide dari CDN (butuh internet). `index.html` adalah prototipe statis lama.
