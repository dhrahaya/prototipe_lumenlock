<?php
namespace App\Http\Controllers;
use App\Models\{Order, Photo};
use App\Services\{Crypto, Keys};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController
{
    public function create(Request $r, Photo $photo)
    {
        return DB::transaction(function () use ($r, $photo) {
            $p = Photo::lockForUpdate()->findOrFail($photo->id);
            abort_if($p->owner_id, 409, 'Foto sudah terjual.');
            $open = Order::where('photo_id', $p->id)->where('status', 'pending')->where('expires_at', '>', now())->first();
            abort_if($open && $open->buyer_id !== $r->user()->id, 409, 'Foto sedang dipesan pembeli lain.');
            $o = $open ?: Order::create(['ref' => 'QR'.strtoupper(Str::random(10)), 'photo_id' => $p->id,
                'buyer_id' => $r->user()->id, 'amount' => $p->price, 'status' => 'pending', 'expires_at' => now()->addMinutes(5)]);
            return ['id' => $o->id, 'ref' => $o->ref];
        });
    }
    private function signature(array $d): string
    {
        return hash_hmac('sha256', "{$d['ref']}|{$d['amount']}|{$d['status']}", Keys::get('qris'));
    }
    // Webhook: satu-satunya jalan sebuah pesanan menjadi lunas
    public function callback(Request $r)
    {
        return $this->settle($r->validate(['ref' => 'required|string', 'amount' => 'required|integer', 'status' => 'required|in:paid', 'signature' => 'required|string']));
    }
    private function settle(array $d): array
    {
        abort_unless(hash_equals($this->signature($d), $d['signature']), 422, 'HMAC tidak cocok: callback ditolak.');
        return DB::transaction(function () use ($d) {
            $o = Order::where('ref', $d['ref'])->lockForUpdate()->firstOrFail();
            abort_unless($o->status === 'pending', 409, 'Pesanan sudah diproses.');
            abort_if($o->expires_at->isPast(), 422, 'QRIS kedaluwarsa.');
            abort_unless((int) $d['amount'] === (int) $o->amount, 422, 'Nominal tidak cocok.');
            $sold = Photo::whereKey($o->photo_id)->whereNull('owner_id')->update(['owner_id' => $o->buyer_id, 'tx' => $o->tx()]);
            abort_unless($sold, 409, 'Foto sudah terjual.');
            $o->update(['status' => 'paid']);
            return ['ok' => true];
        });
    }
    // Simulator bank: menandatangani callback; forge=true mengubah nominal setelah ditandatangani
    public function simulate(Request $r, Order $order)
    {
        abort_unless($order->buyer_id === $r->user()->id, 403);
        $d = ['ref' => $order->ref, 'amount' => $order->amount, 'status' => 'paid'];
        $d['signature'] = $this->signature($d);
        if ($r->boolean('forge')) $d['amount'] = 1000;
        return $this->settle($d);
    }
    public function download(Request $r, Photo $photo)
    {
        abort_unless($photo->owner_id === $r->user()->id, 403, 'Foto ini bukan milik Anda.');
        $order = Order::where('photo_id', $photo->id)->where('status', 'paid')->firstOrFail();
        $png = Crypto::embed($photo->original(), $order->id, Keys::get('watermark'));
        return response()->streamDownload(fn () => print $png, "lumenlock-{$order->tx()}.png", ['Content-Type' => 'image/png']);
    }
}
