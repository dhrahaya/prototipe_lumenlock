<?php
namespace Database\Seeders;
use App\Models\{User, Photo};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $ids = [];
        foreach ([
            ['pembeli01', 'pembeli123', 'pembeli', 'Pembeli #B042'],
            ['pembeli02', 'pembeli123', 'pembeli', 'Pembeli #B099'],
            ['raffiano', 'penjual123', 'penjual', 'Raffiano Ardian'],
            ['alya', 'penjual123', 'penjual', 'Alya Nuha S.F'],
            ['rizky', 'penjual123', 'penjual', 'Muhammad Rizky'],
            ['tasya', 'penjual123', 'penjual', 'Tasya Suhety'],
        ] as [$username, $password, $role, $name]) {
            $ids[$username] = User::create(compact('username', 'password', 'role', 'name') + ['email' => "$username@demo.test"])->id;
        }
        foreach ([
            ['Sprint Terakhir Kota Lama', 'Lari', 'raffiano', 50000, '', 'from-fuchsia-700 to-purple-950', null, null, null],
            ['Hujan Malam Stasiun Tawang', 'Jalanan', 'tasya', 60000, 'Peron stasiun yang basah setelah hujan.', 'from-slate-700 to-slate-950', null, null, null],
            ['Pacer Marathon Simpang Lima', 'Lari', 'rizky', 40000, 'Pacer memimpin kelompok pelari pagi hari.', 'from-emerald-700 to-teal-900', null, null, null],
            ['Senja di Kota Lama Semarang', 'Jalanan', 'alya', 55000, 'Cahaya senja di gang sempit Kota Lama.', 'from-amber-700 to-rose-900', null, null, null],
            ['Pelari Finis Semarang 10K', 'Lari', 'raffiano', 45000, 'Pelari melewati garis finis di Simpang Lima.', 'from-sky-700 to-indigo-900', null, 'pembeli01', 'TX-2026-0891'],
            ['Bunga Kertas Merah Muda', 'Alam', 'alya', 50000, 'Bunga kertas (bougainvillea) merah muda dengan latar hijau yang lembut.', 'from-pink-700 to-emerald-900', '/photos/bunga.jpg', null, null],
        ] as [$title, $category, $seller, $price, $desc, $grad, $img, $owner, $tx]) {
            $img ??= $this->sample($title);
            Photo::create(compact('title', 'category', 'price', 'desc', 'grad', 'img', 'tx')
                + ['seller_id' => $ids[$seller], 'owner_id' => $owner ? $ids[$owner] : null]);
        }
    }

    // Salin foto contoh dari database/seeders/photos ke public/photos
    private function sample(string $title): string
    {
        $file = [
            'Sprint Terakhir Kota Lama' => 'sprint.jpg',
            'Hujan Malam Stasiun Tawang' => 'tawang.jpg',
            'Pacer Marathon Simpang Lima' => 'pacer.jpg',
            'Senja di Kota Lama Semarang' => 'senja.jpg',
            'Pelari Finis Semarang 10K' => 'finis.jpg',
        ][$title];
        @mkdir(public_path('photos'), 0755, true);
        copy(__DIR__."/photos/$file", public_path("photos/$file"));
        return "/photos/$file";
    }
}
