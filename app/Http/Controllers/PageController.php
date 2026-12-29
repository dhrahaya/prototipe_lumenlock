<?php
namespace App\Http\Controllers;
use App\Models\{Photo, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class PageController
{
    public function pembeli(Request $r) { return view('pembeli', ['boot' => $this->state($r)]); }
    public function penjual(Request $r) { return view('penjual', ['boot' => $this->state($r)]); }

    public function state(Request $r): array
    {
        $me = $r->user();
        $role = $me->role === 'penjual' ? 'seller' : 'buyer';
        $photos = Photo::with('seller')->latest('id')->get()
            ->filter(fn ($p) => !$p->owner_id || $p->owner_id === $me->id || $p->seller_id === $me->id)->values();
        $mine = $photos->filter(fn ($p) => $p->owner_id && ($role === 'buyer' ? $p->owner_id === $me->id : $p->seller_id === $me->id));
        return [
            'me' => ['id' => $me->id, 'name' => $me->name, 'role' => $role],
            'users' => User::whereIn('id', $photos->pluck('owner_id')->filter())->get(['id', 'name']),
            'photos' => $photos->map(fn ($p) => [
                'id' => $p->id, 'title' => $p->title, 'cat' => $p->category, 'desc' => $p->desc, 'price' => $p->price,
                'author' => $p->seller->name, 'sellerId' => $p->seller_id, 'img' => "/previews/$p->file.jpg", 'grad' => $p->grad,
                'sha' => $p->verified() ? substr($p->sha256, 0, 8).'...'.substr($p->sha256, -4) : 'TANDA TANGAN TIDAK VALID',
                'phash' => str_pad(base_convert(substr($p->phash, 0, 32), 2, 16), 8, '0', STR_PAD_LEFT).str_pad(base_convert(substr($p->phash, 32), 2, 16), 8, '0', STR_PAD_LEFT), 'status' => $p->owner_id ? 'terjual' : 'tersedia',
                'ownerId' => $p->owner_id, 'txId' => $p->tx,
            ]),
            'purchased' => $mine->map(fn ($p) => [
                'txId' => $p->tx, 'photoId' => $p->id, 'buyerId' => $p->owner_id,
                'url' => $url = URL::temporarySignedRoute('unduh', now()->addSeconds(180), ['photo' => $p->id]),
                'hmacToken' => substr(explode('signature=', $url)[1], 0, 16).'...', 'expiresAt' => (time() + 180) * 1000,
            ])->values(),
        ];
    }
}
