<section id="page-detail" class="page-sec hidden space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Detail Foto &amp; Simulasi Pembelian</h2>
                        <p class="text-sm text-slate-500">Verifikasi tanda tangan digital fotografer sebelum membeli. Setelah pembayaran, foto beserta lisensinya menjadi hak milik Anda.</p>
                    </div>
                    <button type="button" data-goto="gallery" class="text-sm font-medium text-slate-600 hover:text-slate-900">&larr; Kembali ke Galeri</button>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
                        <div id="detail-preview" class="relative h-72 rounded-xl overflow-hidden flex items-center justify-center text-white font-bold text-lg select-none">
                            <div class="watermark-overlay absolute inset-0"></div>
                            <span class="relative z-10 bg-slate-900/55 px-4 py-1.5 rounded-full text-xs tracking-widest uppercase">LumenLock Preview (Low-Res)</span>
                        </div>
                        <div class="mt-4 flex items-center justify-between text-xs text-slate-500">
                            <span id="detail-res">Resolusi Asli: 6000 &times; 4000 px (Terenkripsi)</span>
                            <span class="inline-flex items-center gap-1 text-emerald-700 font-semibold">
                                <i data-lucide="badge-check" class="w-4 h-4"></i> Ed25519 Verified
                            </span>
                        </div>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4">
                        <div>
                            <span id="detail-cat" class="text-xs font-semibold uppercase tracking-wider text-amber-600">Foto Lari</span>
                            <h3 id="detail-title" class="text-xl font-bold text-slate-900 mt-0.5">Pelari Finis Semarang 10K</h3>
                            <p id="detail-author" class="text-sm text-slate-500">Fotografer: Raffiano Ardian</p>
                            <p id="detail-desc" class="text-sm text-slate-600 mt-2"></p>
                        </div>

                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 text-xs space-y-1.5 font-mono">
                            <div class="flex justify-between"><span class="text-slate-500">SHA-256 Foto:</span><span id="detail-sha" class="text-slate-800">8f4c...91a2</span></div>
                            <div class="flex justify-between"><span class="text-slate-500">pHash:</span><span id="detail-phash" class="text-slate-800">a3f09c12e4b8</span></div>
                            <div class="flex justify-between"><span class="text-slate-500">Status Kunci:</span><span class="text-emerald-700 font-semibold">AES-256-GCM (Unik)</span></div>
                        </div>

                        <div class="flex items-center justify-between pt-2 border-t border-slate-200">
                            <div>
                                <span class="text-xs text-slate-500 block">Harga Lisensi Foto</span>
                                <span id="detail-price" class="text-2xl font-extrabold text-slate-900">Rp 45.000</span>
                            </div>
                            <button id="btn-buy-photo" type="button" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm shadow-sm transition">
                                Beli dengan QRIS
                            </button>
                        </div>
                    </div>
                </div>
            </section>
