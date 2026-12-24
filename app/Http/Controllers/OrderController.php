<?php
namespace App\Http\Controllers;
use App\Models\{Photo, Order};
use App\Services\Crypto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB};

class OrderController
{
    private function sign(Request $r, Photo $p, string $ref): string
    {
        return hash_hmac('sha256', "$ref|$p->id|$p->price|{$r->user()->id}", config('app.key'));
    }
    public function qris(Request $r, Photo $photo)
    {
        abort_if($photo->order, 409, 'Foto sudah terjual.');
        $ref = 'QR'.strtoupper(bin2hex(random_bytes(4))).'-'.(time() + 300);
        return ['ref' => $ref, 'sig' => $this->sign($r, $photo, $ref)];
    }
    public function pay(Request $r, Photo $photo)
    {
        $d = $r->validate(['ref' => 'required|string', 'sig' => 'required|string']);
        abort_unless(hash_equals($this->sign($r, $photo, $d['ref']), $d['sig']), 422, 'HMAC callback tidak cocok: ditolak.');
        abort_if((int) substr(strrchr($d['ref'], '-'), 1) < time(), 422, 'QRIS kedaluwarsa.');
        DB::transaction(function () use ($r, $photo) {
            $p = Photo::lockForUpdate()->findOrFail($photo->id);
            abort_if($p->order()->exists(), 409, 'Foto sudah terjual.');
            Order::create(['photo_id' => $p->id, 'buyer_id' => $r->user()->id, 'amount' => $p->price]);
        });
        return ['ok' => true];
    }
    public function download(Request $r, Order $order)
    {
        abort_unless($order->buyer_id === $r->user()->id, 403);
        $png = Crypto::embed($order->photo->original(), $order->id);
        return response()->streamDownload(fn () => print $png, "lumenlock-{$order->id}.png", ['Content-Type' => 'image/png']);
    }
}
