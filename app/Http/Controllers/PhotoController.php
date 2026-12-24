<?php
namespace App\Http\Controllers;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PhotoController
{
    private array $rules = ['title' => 'required|max:100', 'desc' => 'nullable|max:500', 'price' => 'required|integer|min:10000|max:100000000'];

    public function store(Request $r)
    {
        $d = $r->validate($this->rules + ['category' => 'required|in:Lari,Model,Jalanan,Alam', 'image' => 'required|image|mimes:jpg,jpeg,png|max:8192']);
        unset($d['image']);
        if ($file = $r->file('image')) {
            $name = Str::uuid().'.'.$file->extension();
            $file->move(public_path('photos'), $name);
            $d['img'] = "/photos/$name";
        }
        Photo::create($d + ['seller_id' => $r->user()->id, 'grad' => 'from-violet-700 to-slate-900']);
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
        if ($photo->img) @unlink(public_path($photo->img));
        $photo->delete();
        return ['ok' => true];
    }
    public function buy(Request $r, Photo $photo)
    {
        $tx = sprintf('TX-2026-%04d', 891 + Photo::whereNotNull('owner_id')->count());
        $done = Photo::whereKey($photo->id)->whereNull('owner_id')->update(['owner_id' => $r->user()->id, 'tx' => $tx]);
        abort_unless($done, 409, 'Foto sudah terjual.');
        return ['ok' => true];
    }
    public function download(Request $r, Photo $photo)
    {
        abort_unless($photo->owner_id === $r->user()->id, 403, 'Foto ini bukan milik Anda.');
        abort_unless($photo->img, 404, 'Foto contoh ini tidak punya berkas gambar.');
        return response()->download(public_path($photo->img));
    }
}
