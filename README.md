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
