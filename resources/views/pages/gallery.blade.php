<section id="page-gallery" class="page-sec space-y-6">
                <div class="bg-slate-900 text-white rounded-2xl p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="space-y-1.5">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-500/20 text-amber-300">
                            <i data-lucide="lock" class="w-3 h-3"></i> Berkas Asli Terenkripsi AES-256-GCM
                        </span>
                        <h2 class="text-xl sm:text-2xl font-bold">Katalog Foto</h2>
                        <p class="text-sm text-slate-300">Pratinjau beresolusi rendah dengan watermark kasat mata. Berkas asli hanya didekripsi setelah transaksi sah. Foto yang sudah terjual menjadi hak milik pembeli dan otomatis hilang dari katalog.</p>
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <button type="button" data-goto="upload" data-roles="seller" class="px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold text-sm transition">
                            Unggah Foto
                        </button>
                        <button type="button" data-goto="leak" data-roles="seller" class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-white font-semibold text-sm border border-slate-700 transition">
                            Uji Lacak Bocor
                        </button>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex flex-wrap gap-2" id="cat-filters">
                        <button type="button" data-cat="Semua" class="cat-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-900 text-white">Semua</button>
                        <button type="button" data-cat="Lari" class="cat-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-slate-200 text-slate-700">Foto Lari</button>
                        <button type="button" data-cat="Model" class="cat-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-slate-200 text-slate-700">Foto Model</button>
                        <button type="button" data-cat="Jalanan" class="cat-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-slate-200 text-slate-700">Jalanan (Street)</button>
                        <button type="button" data-cat="Alam" class="cat-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-slate-200 text-slate-700">Alam (Flora)</button>
                    </div>
                    <input id="search-photo" type="text" aria-label="Cari judul atau fotografer" placeholder="Cari judul atau fotografer..." class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white w-full sm:w-64" />
                </div>

                <div id="gallery-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5"></div>
            </section>
