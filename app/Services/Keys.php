<?php
namespace App\Services;

class Keys
{
    public static function get(string $use): string
    {
        $master = base64_decode((string) config('lumen.key'));
        abort_if(strlen($master) !== 32, 500, 'LUMEN_KEY di .env belum diisi (32 byte base64).');
        return Crypto::derive($master, $use);
    }
}
