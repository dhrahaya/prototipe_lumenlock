<?php
// php tests/crypto_check.php  (dari folder proyek)
require __DIR__.'/../app/Services/Crypto.php';
use App\Services\Crypto as C;

function show(string $name, bool $ok) { echo ($ok ? 'LULUS  ' : 'GAGAL  ').$name.PHP_EOL; }
function jpg($im, int $q): string { ob_start(); imagejpeg($im, null, $q); return ob_get_clean(); }

$key = random_bytes(32);
$blob = C::seal('data uji', $key);
show('AES-GCM dekripsi normal', C::open($blob, $key) === 'data uji');
show('AES-GCM kunci salah ditolak', C::open($blob, random_bytes(32)) === null);
$bad = $blob; $bad[30] = $bad[30] ^ "\1";
show('AES-GCM 1 byte diubah ditolak', C::open($bad, $key) === null);
$pair = sodium_crypto_sign_keypair(); $pub = sodium_crypto_sign_publickey($pair);
$sig = sodium_crypto_sign_detached('hash', sodium_crypto_sign_secretkey($pair));
show('Ed25519 asli valid', sodium_crypto_sign_verify_detached($sig, 'hash', $pub));
show('Ed25519 data diubah ditolak', !sodium_crypto_sign_verify_detached($sig, 'hasH', $pub));

foreach (glob(__DIR__.'/../database/seeders/{photos/*.jpg,bunga.jpg}', GLOB_BRACE) as $file) {
    echo PHP_EOL.basename($file).PHP_EOL;
    $orig = file_get_contents($file);
    $marked = C::embed($orig, 123, $key);
    $im = imagecreatefromstring($marked); $w = imagesx($im); $h = imagesy($im);
    show('watermark PNG utuh', C::extract($marked, $key) === 123);
    foreach ([90, 70, 50] as $q) show("watermark JPEG $q", C::extract(jpg($im, $q), $key) === 123);
    show('watermark resize 50%', C::extract(jpg(imagescale($im, intdiv($w, 2)), 90), $key) === 123);
    show('watermark crop 10%', C::extract(jpg(imagecrop($im, ['x' => 0, 'y' => 0, 'width' => (int) ($w*.9), 'height' => (int) ($h*.9)]), 90), $key) === 123);
    show('tanpa watermark tidak terbaca', C::extract($orig, $key) === null);
    echo 'pHash jarak setelah JPEG 70: '.C::distance(C::phash($orig), C::phash(jpg($im, 70))).' dari 64'.PHP_EOL;
}
