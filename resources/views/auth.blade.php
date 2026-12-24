@extends('layout')
@section('body')
<!-- Login -->
    <div id="login-screen" class="fixed inset-0 z-50 bg-slate-50 overflow-y-auto flex justify-center p-4">
        <div class="w-full max-w-md space-y-5 my-auto">
            <div class="flex items-center gap-3 justify-center">
                <div class="logo-mark w-14 h-14" role="img" aria-label="Logo LumenLock"></div>
                <div>
                    <h1 class="text-xl font-extrabold text-slate-900 leading-tight">LumenLock</h1>
                    <p class="text-xs text-slate-500">Platform Jual Foto Aman</p>
                </div>
            </div>
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-4">
                <div id="auth-mode" class="grid grid-cols-2 border-b border-slate-200 text-sm font-semibold"></div>
                <h2 id="auth-title" class="text-base font-bold text-slate-900"></h2>
                <p class="text-xs font-semibold text-slate-700 -mb-2">Saya ingin menjadi</p>
                <div id="login-tabs" class="grid grid-cols-2 gap-1 bg-slate-100 p-1 rounded-xl text-xs font-semibold"></div>
                <p id="login-desc" class="text-xs text-slate-500"></p>
                <p id="auth-info" class="hidden text-xs font-medium text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-lg px-3 py-2"></p>
                <form id="login-form" class="space-y-3">
                    <div>
                        <label for="login-user" class="block text-xs font-semibold text-slate-700 mb-1">Nama pengguna</label>
                        <input id="login-user" type="text" autocomplete="username" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm" required />
                    </div>
                    <div>
                        <label for="login-pass" class="block text-xs font-semibold text-slate-700 mb-1">Kata sandi</label>
                        <input id="login-pass" type="password" autocomplete="current-password" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm" required />
                    </div>
                    <p id="login-error" class="hidden text-xs font-medium text-rose-700 bg-rose-50 border border-rose-200 rounded-lg px-3 py-2"></p>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition">Masuk</button>
                </form>
                <form id="register-form" class="hidden space-y-3">
                    <div id="reg-fields" class="space-y-3"></div>
                    <p id="reg-error" class="hidden text-xs font-medium text-rose-700 bg-rose-50 border border-rose-200 rounded-lg px-3 py-2"></p>
                    <button type="submit" id="reg-submit" class="w-full py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition">Buat akun</button>
                </form>
                <p class="text-[11px] text-slate-400">Akun demo di mode Masuk sudah terisi otomatis. Pada produksi, kata sandi disimpan sebagai hash Argon2id/Bcrypt.</p>
            </div>
        </div>
    </div>

    <script src="/js/core.js"></script><script src="/js/api.js"></script><script src="/js/auth.js"></script>
@endsection
