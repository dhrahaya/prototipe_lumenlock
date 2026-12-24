<section id="page-manage" class="page-sec hidden space-y-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Kelola Foto &amp; Riwayat Penjualan</h2>
                    <p class="text-sm text-slate-500">Penjual dapat mengedit judul, deskripsi, dan harga, atau menghapus foto miliknya selama belum terjual. Foto yang sudah terjual menjadi hak milik pembeli dan terkunci.</p>
                </div>
                <div id="manage-list" class="space-y-3"></div>
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm overflow-x-auto">
                    <h3 class="text-sm font-bold text-slate-900 mb-3">Riwayat Penjualan</h3>
                    <table class="w-full text-left border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-slate-100 text-slate-700">
                                <th class="px-3 py-2 font-semibold">ID Transaksi</th>
                                <th class="px-3 py-2 font-semibold">Foto</th>
                                <th class="px-3 py-2 font-semibold">Pemilik Baru</th>
                                <th class="px-3 py-2 font-semibold">Harga</th>
                            </tr>
                        </thead>
                        <tbody id="sales-body" class="divide-y divide-slate-200"></tbody>
                    </table>
                </div>
            </section>
