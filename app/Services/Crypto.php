<?php
namespace App\Services;

class Crypto
{
    private static function kek(): string
    {
        $k = base64_decode(config('app.kek') ?: env('LUMEN_KEK', ''));
        abort_if(strlen($k) !== 32, 500, 'LUMEN_KEK belum diatur di .env');
        return $k;
    }
    // AES-256-GCM; keluaran = IV(12) | tag(16) | ciphertext
    public static function seal(string $data, ?string $key = null): string
    {
        $iv = random_bytes(12);
        $c = openssl_encrypt($data, 'aes-256-gcm', $key ?? self::kek(), OPENSSL_RAW_DATA, $iv, $tag);
        return $iv.$tag.$c;
    }
    public static function open(string $blob, ?string $key = null): string
    {
        $p = openssl_decrypt(substr($blob, 28), 'aes-256-gcm', $key ?? self::kek(), OPENSSL_RAW_DATA, substr($blob, 0, 12), substr($blob, 12, 16));
        abort_if($p === false, 422, 'Dekripsi gagal: data diubah atau kunci salah.');
        return $p;
    }
    public static function payload(int $orderId): string
    {
        $id = sprintf('LL%08d', $orderId);
        return $id.substr(hash_hmac('sha256', $id, self::kek()), 0, 16);
    }
    // Watermark LSB pada kanal biru (26 byte). Hanya bertahan pada PNG utuh.
    public static function embed(string $bytes, int $orderId): string
    {
        $im = imagecreatefromstring($bytes);
        imagepalettetotruecolor($im);
        $bits = '';
        foreach (str_split(self::payload($orderId)) as $ch) $bits .= sprintf('%08b', ord($ch));
        $w = imagesx($im);
        foreach (str_split($bits) as $i => $bit) {
            $x = $i % $w; $y = intdiv($i, $w);
            imagesetpixel($im, $x, $y, (imagecolorat($im, $x, $y) & ~1) | (int) $bit);
        }
        ob_start(); imagepng($im); return ob_get_clean();
    }
    public static function extract(string $bytes): ?int
    {
        $im = @imagecreatefromstring($bytes);
        if (!$im || imagesx($im) * imagesy($im) < 208) return null;
        imagepalettetotruecolor($im);
        $w = imagesx($im); $out = ''; $c = 0;
        for ($i = 0; $i < 208; $i++) {
            $c = ($c << 1) | (imagecolorat($im, $i % $w, intdiv($i, $w)) & 1);
            if ($i % 8 === 7) { $out .= chr($c); $c = 0; }
        }
        $id = (int) substr($out, 2, 8);
        return hash_equals(self::payload($id), $out) ? $id : null;
    }
    public static function dhash(string $bytes): string
    {
        $s = imagescale(imagecreatefromstring($bytes), 9, 8);
        $gray = function ($x, $y) use ($s) { $c = imagecolorsforindex($s, imagecolorat($s, $x, $y)); return $c['red']*.3 + $c['green']*.59 + $c['blue']*.11; };
        $bits = '';
        for ($y = 0; $y < 8; $y++) for ($x = 0; $x < 8; $x++) $bits .= $gray($x, $y) > $gray($x+1, $y) ? '1' : '0';
        return $bits;
    }
}
