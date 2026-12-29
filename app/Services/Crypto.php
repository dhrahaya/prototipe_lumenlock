<?php
namespace App\Services;

/** PHP murni (GD, OpenSSL, sodium) agar bisa diuji tanpa Laravel. */
class Crypto
{
    const N = 512, STEP = 64.0, BITS = 96;

    public static function derive(string $master, string $use): string { return hash_hkdf('sha256', $master, 32, $use); }

    public static function seal(string $data, string $key): string
    {
        $iv = random_bytes(12);
        $c = openssl_encrypt($data, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
        return $iv.$tag.$c;
    }
    public static function open(string $blob, string $key): ?string
    {
        $p = openssl_decrypt(substr($blob, 28), 'aes-256-gcm', $key, OPENSSL_RAW_DATA, substr($blob, 0, 12), substr($blob, 12, 16));
        return $p === false ? null : $p;
    }
    private static function resize($im, int $w, int $h)
    {
        $out = imagecreatetruecolor($w, $h);
        imagecopyresampled($out, $im, 0, 0, 0, 0, $w, $h, imagesx($im), imagesy($im));
        return $out;
    }
    private static function luma($im, int $x, int $y): float
    {
        $c = imagecolorat($im, $x, $y);
        return .299 * (($c >> 16) & 255) + .587 * (($c >> 8) & 255) + .114 * ($c & 255);
    }
    private static function basis(): array
    {
        $b = [];
        for ($y = 0; $y < 8; $y++) for ($x = 0; $x < 8; $x++) $b[$y][$x] = .25 * cos((2*$x+1)*2*M_PI/16) * cos((2*$y+1)*M_PI/16);
        return $b;
    }
    // Koefisien DCT (2,1) tiap blok 8x8 pada gambar yang dinormalkan ke 512x512
    private static function coefficients($im): array
    {
        $s = self::resize($im, self::N, self::N); $b = self::basis(); $out = [];
        for ($by = 0; $by < 64; $by++) for ($bx = 0; $bx < 64; $bx++) {
            $sum = 0.0;
            for ($y = 0; $y < 8; $y++) for ($x = 0; $x < 8; $x++) $sum += self::luma($s, $bx*8+$x, $by*8+$y) * $b[$y][$x];
            $out[] = $sum;
        }
        return $out;
    }
    private static function payload(int $id, string $key): string
    {
        $head = 'LL'.pack('N', $id);
        return $head.substr(hash_hmac('sha256', $head, $key, true), 0, 6);
    }
    private static function bit(string $data, int $i): int { return (ord($data[intdiv($i, 8)]) >> (7 - $i % 8)) & 1; }

    /** Watermark DCT (QIM), diulang di seluruh gambar. Keluaran PNG. */
    public static function embed(string $bytes, int $id, string $key): string
    {
        $im = imagecreatefromstring($bytes);
        imagepalettetotruecolor($im);
        $w = imagesx($im); $h = imagesy($im); $data = self::payload($id, $key); $b = self::basis();
        for ($pass = 0; $pass < 2; $pass++) {
            $delta = imagecreatetruecolor(self::N, self::N);
            foreach (self::coefficients($im) as $n => $c) {
                $bit = self::bit($data, $n % self::BITS);
                $target = (2 * round(($c / self::STEP - $bit) / 2) + $bit) * self::STEP;
                for ($y = 0; $y < 8; $y++) for ($x = 0; $x < 8; $x++) {
                    $v = max(0, min(255, (int) round(128 + ($target - $c) * $b[$y][$x])));
                    imagesetpixel($delta, ($n % 64)*8+$x, intdiv($n, 64)*8+$y, $v * 0x010101);
                }
            }
            $full = self::resize($delta, $w, $h);
            for ($y = 0; $y < $h; $y++) for ($x = 0; $x < $w; $x++) {
                $d = (imagecolorat($full, $x, $y) & 255) - 128;
                if (!$d) continue;
                $p = imagecolorat($im, $x, $y);
                imagesetpixel($im, $x, $y, (max(0, min(255, (($p >> 16) & 255) + $d)) << 16)
                    | (max(0, min(255, (($p >> 8) & 255) + $d)) << 8) | max(0, min(255, ($p & 255) + $d)));
            }
        }
        ob_start(); imagepng($im); return ob_get_clean();
    }
    public static function extract(string $bytes, string $key): ?int
    {
        $im = @imagecreatefromstring($bytes);
        if (!$im) return null;
        imagepalettetotruecolor($im);
        $votes = array_fill(0, self::BITS, 0.0);
        foreach (self::coefficients($im) as $n => $c) $votes[$n % self::BITS] += cos(M_PI * $c / self::STEP);
        $bits = implode('', array_map(fn ($v) => $v < 0 ? '1' : '0', $votes));
        $data = implode('', array_map(fn ($byte) => chr(bindec($byte)), str_split($bits, 8)));
        $id = unpack('N', substr($data, 2, 4))[1];
        return hash_equals(self::payload($id, $key), $data) ? $id : null;
    }
    /** pHash: DCT 32x32, 8x8 frekuensi rendah, ambang median. */
    public static function phash(string $bytes): string
    {
        $s = self::resize(imagecreatefromstring($bytes), 32, 32);
        $v = [];
        for ($u = 0; $u < 8; $u++) for ($k = 0; $k < 8; $k++) {
            $sum = 0.0;
            for ($y = 0; $y < 32; $y++) for ($x = 0; $x < 32; $x++)
                $sum += self::luma($s, $x, $y) * cos((2*$x+1)*$k*M_PI/64) * cos((2*$y+1)*$u*M_PI/64);
            $v[] = $sum;
        }
        $sorted = $v; sort($sorted); $median = $sorted[32];
        return implode('', array_map(fn ($c) => $c > $median ? '1' : '0', $v));
    }
    public static function distance(string $a, string $b): int { return count(array_diff_assoc(str_split($a), str_split($b))); }
}
