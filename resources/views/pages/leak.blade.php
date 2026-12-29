<section id="page-leak" class="page-sec hidden space-y-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Verifikasi &amp; Pelacakan Kebocoran Foto</h2>
                    <p class="text-sm text-slate-500">Unggah atau pilih sampel foto "bocor" untuk mengekstrak ID transaksi pembeli (DCT), mencocokkan pHash, dan memverifikasi tanda tangan Ed25519.</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4">
                        <h3 class="text-sm font-bold text-slate-900">Unggah Sampel Foto Bocor</h3>
<input id="leak-file" type="file" accept="image/*" aria-label="Sampel foto bocor" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
<button id="btn-run-extract" type="button" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition">
                            Ekstrak Watermark &amp; Verifikasi Tanda Tangan
                        </button>
                    </div>

                    <div id="leak-result" class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-3">
                        <h3 class="text-sm font-bold text-slate-900">Hasil Forensik Kriptografi</h3>
                        <div id="leak-output" class="text-sm text-slate-600">
                            Pilih sampel foto bocor dan klik tombol ekstraksi untuk melihat hasil pelacakan ID pembeli dan verifikasi tanda tangan fotografer.
                        </div>
                    </div>
                </div>
            </section>
