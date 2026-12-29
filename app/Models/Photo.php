<?php
namespace App\Models;
use App\Services\{Crypto, Keys};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Photo extends Model
{
    protected $guarded = [];
    public function seller() { return $this->belongsTo(User::class, 'seller_id'); }

    public static function publish(User $seller, array $data, string $bytes): self
    {
        $name = (string) Str::uuid();
        $dek = random_bytes(32);
        @mkdir(storage_path('app/vault'), 0700, true);
        @mkdir(public_path('previews'), 0755, true);

        $im = imagescale(imagecreatefromstring($bytes), 480);
        $white = imagecolorallocatealpha($im, 255, 255, 255, 70);
        for ($x = -imagesy($im); $x < 480; $x += 90) {
            imageline($im, $x, imagesy($im), $x + imagesy($im), 0, $white);
            imagestring($im, 5, max(0, $x + 90), ($x + 800) % imagesy($im), 'LUMENLOCK', $white);
        }
        imagejpeg($im, public_path("previews/$name.jpg"), 70);
        file_put_contents(storage_path("app/vault/$name.enc"), Crypto::seal($bytes, $dek));

        $sha = hash('sha256', $bytes);
        return self::create($data + [
            'seller_id' => $seller->id, 'file' => $name, 'sha256' => $sha, 'phash' => Crypto::phash($bytes),
            'wrapped_key' => base64_encode(Crypto::seal($dek, Keys::get('kek'))), 'signature' => $seller->sign($sha),
        ]);
    }
    public function verified(): bool
    {
        return sodium_crypto_sign_verify_detached(base64_decode($this->signature), $this->sha256, base64_decode($this->seller->sign_public));
    }
    public function original(): string
    {
        $dek = Crypto::open(base64_decode($this->wrapped_key), Keys::get('kek'));
        abort_if($dek === null, 422, 'Kunci salah atau DEK rusak.');
        $bytes = Crypto::open(file_get_contents(storage_path("app/vault/$this->file.enc")), $dek);
        abort_if($bytes === null, 422, 'Ciphertext diubah: tag GCM tidak cocok.');
        abort_unless(hash_equals($this->sha256, hash('sha256', $bytes)) && $this->verified(), 422, 'Hash atau tanda tangan Ed25519 tidak valid.');
        return $bytes;
    }
}
