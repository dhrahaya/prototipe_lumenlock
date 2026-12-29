<?php
namespace App\Http\Controllers;
use App\Models\{Order, Photo, User};
use App\Services\{Crypto, Keys};
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PhotoController
{
    private array $rules = ['title' => 'required|max:100', 'desc' => 'nullable|max:500', 'price' => 'required|integer|min:10000|max:100000000'];

    public function store(Request $r)
    {
        $d = $r->validate($this->rules + ['category' => 'required|in:Lari,Model,Jalanan,Alam', 'image' => 'required|image|mimes:jpg,jpeg,png|max:8192|dimensions:max_width=4000,max_height=4000']);
        unset($d['image']);
        Photo::publish($r->user(), $d + ['grad' => 'from-violet-700 to-slate-900'], file_get_contents($r->file('image')->getRealPath()));
        return ['ok' => true];
    }
    private function own(Request $r, Photo $p): void
    {
        abort_unless($p->seller_id === $r->user()->id, 403, 'Bukan foto Anda.');
        abort_if($p->owner_id, 422, 'Foto terjual tidak bisa diubah.');
    }
    public function update(Request $r, Photo $photo)
    {
        $this->own($r, $photo);
        $photo->update($r->validate($this->rules));
        return ['ok' => true];
    }
    public function destroy(Request $r, Photo $photo)
    {
        $this->own($r, $photo);
        @unlink(public_path("previews/$photo->file.jpg"));
        @unlink(storage_path("app/vault/$photo->file.enc"));
        Order::where('photo_id', $photo->id)->delete();
        $photo->delete();
        return ['ok' => true];
    }
    public function trace(Request $r)
    {
        $r->validate(['sample' => 'required|image|max:30720|dimensions:max_width=6000,max_height=6000']);
        $bytes = file_get_contents($r->file('sample')->getRealPath());
        $order = ($id = Crypto::extract($bytes, Keys::get('watermark'))) ? Order::with('photo')->find($id) : null;
        if ($order && $order->photo->seller_id === $r->user()->id) {
            $buyer = User::find($order->buyer_id)->name;
            return ['message' => "Watermark terbaca, HMAC valid. Pembeli: $buyer, {$order->tx()}, foto: {$order->photo->title}."];
        }
        $hash = Crypto::phash($bytes);
        $near = Photo::where('seller_id', $r->user()->id)->get()->sortBy(fn ($p) => Crypto::distance($p->phash, $hash))->first();
        $msg = $near && Crypto::distance($near->phash, $hash) <= 12
            ? "Mirip \"{$near->title}\" (pHash, jarak ".Crypto::distance($near->phash, $hash)."/64), tetapi watermark pembeli tidak terbaca."
            : 'Tidak ada watermark atau foto yang cocok.';
        return response(['message' => $msg], 422);
    }
}
