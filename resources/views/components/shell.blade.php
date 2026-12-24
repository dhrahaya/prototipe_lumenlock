<!-- Modal -->
    <div id="modal" role="dialog" aria-modal="true" aria-labelledby="modal-title" class="fixed inset-0 z-[45] hidden items-center justify-center p-4 bg-slate-900/50 overflow-y-auto">
        <div id="modal-body" class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6"></div>
    </div>

    <!-- Toast -->
    <div id="toast" class="fixed bottom-5 right-5 z-50 hidden items-center gap-2 bg-slate-900 text-white px-4 py-3 rounded-xl shadow-lg text-sm font-medium">
        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i>
        <span id="toast-msg">Berhasil</span>
    </div>

    <!-- Header -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="w-full px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <button id="mobile-menu-btn" type="button" class="lg:hidden p-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100" aria-label="Menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <a href="#" id="home-link" aria-label="Ke halaman utama" class="flex items-center gap-3">
                    <div class="logo-mark w-10 h-10" role="img" aria-label="Logo LumenLock"></div>
                    <div>
                        <h1 class="text-base font-extrabold text-slate-900 leading-tight tracking-tight">LumenLock</h1>
                        <p class="text-xs text-slate-500 hidden sm:block">Platform Jual Foto Aman</p>
                    </div>
                </a>
            </div>

            <div class="relative">
                <button id="avatar-btn" type="button" aria-label="Menu akun" aria-expanded="false" aria-controls="account-menu" class="flex items-center gap-2 p-1 pr-2 rounded-full hover:bg-slate-100">
                    <span id="avatar-initial" class="w-9 h-9 rounded-full bg-slate-900 text-white text-sm font-bold uppercase flex items-center justify-center shrink-0">?</span>
                    <span id="avatar-name" class="text-sm font-semibold text-slate-900 max-w-[6rem] sm:max-w-[12rem] truncate">-</span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 shrink-0"></i>
                </button>
                <div id="account-menu" class="hidden absolute right-0 top-12 w-56 bg-white border border-slate-200 rounded-xl shadow-lg p-2">
                    <div class="px-3 py-2 border-b border-slate-100 mb-1">
                        <p id="user-name" class="text-sm font-semibold text-slate-900 truncate">-</p>
                        <p id="user-role" class="text-xs text-slate-500">-</p>
                    </div>
                    <button id="btn-goto-cart" data-roles="buyer" type="button" class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100">
                        <i data-lucide="download" class="w-4 h-4"></i>
                        <span>Foto Saya (<span id="purchased-count">0</span>)</span>
                    </button>
                    <button id="btn-crypto" type="button" class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100">
                        <i data-lucide="shield-check" class="w-4 h-4"></i><span>Detail Kriptografi</span>
                    </button>
                    <button id="btn-logout" type="button" class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50">
                        <i data-lucide="log-out" class="w-4 h-4"></i><span>Logout</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <div class="flex-1 flex w-full">
        <!-- Sidebar -->
        <aside class="hidden lg:flex flex-col w-64 bg-white border-r border-slate-200 p-4 gap-1 shrink-0">
            <div class="px-3 py-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Menu <span id="side-role-label"></span></div>
            <div id="side-nav" class="flex flex-col gap-1"></div>
        </aside>

        <!-- Mobile Drawer -->
        <div id="mobile-drawer" class="fixed inset-0 z-40 hidden lg:hidden">
            <div id="mobile-backdrop" class="absolute inset-0 bg-slate-900/40"></div>
            <div class="relative w-64 max-w-[80vw] h-full bg-white p-4 flex flex-col gap-1 shadow-xl">
                <div class="flex items-center justify-between pb-3 mb-2 border-b border-slate-200">
                    <span class="font-bold text-sm text-slate-900">Menu LumenLock</span>
                    <button id="close-mobile" type="button" aria-label="Tutup menu" class="p-1 rounded text-slate-500 hover:bg-slate-100">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
                <div id="drawer-nav" class="flex flex-col gap-1"></div>
            </div>
        </div>

        