<?php
namespace App\Models;
use App\Services\{Crypto, Keys};
use Illuminate\Foundation\Auth\User as Base;

class User extends Base
{
    protected $guarded = [];
    protected $hidden = ['password', 'remember_token', 'sign_secret'];
    protected $casts = ['password' => 'hashed'];

    protected static function booted(): void
    {
        static::creating(function (User $u) {
            if ($u->role !== 'penjual') return;
            $pair = sodium_crypto_sign_keypair();
            $u->sign_public = base64_encode(sodium_crypto_sign_publickey($pair));
            $u->sign_secret = base64_encode(Crypto::seal(sodium_crypto_sign_secretkey($pair), Keys::get('signing-keys')));
        });
    }
    public function sign(string $message): string
    {
        return base64_encode(sodium_crypto_sign_detached($message, Crypto::open(base64_decode($this->sign_secret), Keys::get('signing-keys'))));
    }
}
