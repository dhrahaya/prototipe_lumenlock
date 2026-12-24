<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController
{
    public function login(Request $r)
    {
        $d = $r->validate(['username' => 'required', 'password' => 'required', 'role' => 'required|in:buyer,seller']);
        $d['role'] = $d['role'] === 'seller' ? 'penjual' : 'pembeli';
        abort_unless(Auth::attempt($d), 422, 'Nama pengguna, kata sandi, atau peran salah.');
        $r->session()->regenerate();
        return ['ok' => true];
    }
    public function register(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|max:60', 'email' => 'required|email|unique:users', 'role' => 'required|in:buyer,seller',
            'username' => 'required|regex:/^[a-z0-9]{4,30}$/|unique:users', 'password' => 'required|min:8|confirmed',
        ]);
        $d['role'] = $d['role'] === 'seller' ? 'penjual' : 'pembeli';
        Auth::login(User::create($d));
        $r->session()->regenerate();
        return ['ok' => true];
    }
    public function logout(Request $r)
    {
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return ['ok' => true];
    }
}
