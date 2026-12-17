# LumenLock — Platform Jual Foto Aman

Prototipe antarmuka web **LumenLock**, platform jual foto (misalnya foto jalanan dan event lari) yang dilindungi dengan enkripsi, tanda tangan digital, dan watermark tak kasat mata.

**Demo:** https://dhrahaya.github.io/prototipe_lumenlock/

> Proyek UAS mata kuliah **Kriptografi** (3 SKS, Semester 5), Teknik Informatika S1, Universitas Dian Nuswantoro. Repositori ini berisi prototipe untuk **Tugas 4 – Riset dan Analisis Kebutuhan** (Jalur 2: Implementasi Kriptografi pada Aplikasi).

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

## Fitur Prototipe

- **Daftar & Masuk** dengan pilihan peran Pembeli atau Penjual. Formulir pendaftaran berbeda untuk tiap peran.
- **Galeri & katalog** pratinjau beresolusi rendah dengan watermark kasat mata, filter kategori, dan pencarian.
- **Detail foto** berisi metadata, hash SHA-256, pHash, dan status tanda tangan Ed25519.
- **Pembayaran QRIS (simulasi)** dengan kode QR dinamis, hitung mundur, dan verifikasi callback HMAC (termasuk simulasi callback palsu yang ditolak).
- **Foto Saya & unduhan HMAC** untuk pembeli, dengan token unduhan berbatas waktu.
- **Studio Fotografer** untuk mengunggah foto (simulasi pipeline SHA-256, Ed25519, dan AES-256-GCM).
- **Kelola Foto & Penjualan** untuk mengedit atau menghapus foto yang belum terjual dan melihat riwayat penjualan.
- **Lacak Kebocoran** untuk mengekstrak ID transaksi dari foto bocor, memeriksa HMAC, mencocokkan pHash, dan memverifikasi Ed25519 (simulasi).
- **Uji Ketahanan** berupa grafik target keterbacaan watermark terhadap kompresi JPEG, resize, crop, dan AI inpainting.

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

## Menjalankan Prototipe

Prototipe ini murni frontend satu berkas HTML, tanpa instalasi.

1. Buka tautan demo di atas, atau unduh repositori ini lalu buka `index.html` di browser.
2. Masuk memakai akun demo, atau daftar akun baru.

Koneksi internet diperlukan untuk memuat Tailwind CSS, Chart.js, dan Lucide dari CDN.

## Catatan

- Ini adalah **prototipe antarmuka**. Backend belum dibangun.
- Semua data (akun, foto, transaksi) disimpan di memori browser dan kembali ke data awal saat halaman dimuat ulang.
- Enkripsi, tanda tangan, watermark, dan QRIS pada prototipe hanya **simulasi** untuk menunjukkan alur. Implementasi kriptografi sebenarnya dijadwalkan pada tahap berikutnya.

## Struktur Berkas

```
├── index.html      # prototipe antarmuka LumenLock
└── README.md
```
