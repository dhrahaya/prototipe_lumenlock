<section id="page-upload" class="page-sec hidden space-y-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Studio Fotografer — Unggah &amp; Proteksi Foto</h2>
                    <p class="text-sm text-slate-500">Simulasi alur pengamanan saat fotografer mengunggah foto asli resolusi penuh ke platform.</p>
                </div>

                <form id="upload-form" class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-5 max-w-3xl">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="up-title" class="block text-xs font-semibold text-slate-700 mb-1">Judul Foto</label>
                            <input id="up-title" type="text" placeholder="Contoh: Golden Hour di Lawang Sewu" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm" required />
                        </div>
                        <div>
                            <label for="up-cat" class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                            <select id="up-cat" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                                <option value="Lari">Foto Lari</option>
                                <option value="Model">Foto Model</option>
                                <option value="Jalanan">Jalanan (Street)</option>
                                <option value="Alam">Alam (Flora)</option>
                            </select>
                        </div>
                        <div>
                            <label for="up-author" class="block text-xs font-semibold text-slate-700 mb-1">Nama Fotografer</label>
                            <input id="up-author" type="text" value="" readonly class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm bg-slate-100 text-slate-600" required />
                        </div>
                        <div>
                            <label for="up-price" class="block text-xs font-semibold text-slate-700 mb-1">Harga Lisensi (Rp)</label>
                            <input id="up-price" type="number" value="50000" min="10000" step="5000" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm" required />
                        </div>
                        <div class="sm:col-span-2">
                            <label for="up-desc" class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi (opsional)</label>
                            <textarea id="up-desc" rows="2" placeholder="Ceritakan singkat momen atau detail teknis foto..." class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm"></textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="up-file" class="block text-xs font-semibold text-slate-700 mb-1">Berkas Foto (wajib, JPG/PNG, maks 8 MB)</label>
                            <input id="up-file" type="file" required accept="image/png,image/jpeg" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200" />
                            <p class="text-[11px] text-slate-400 mt-1">Jika berkas dipilih, SHA-256 dihitung langsung di browser menggunakan Web Crypto API dan gambar dipakai sebagai pratinjau.</p>
                        </div>
                    </div>

                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-xs text-slate-600 space-y-1.5">
                        <p class="font-bold text-slate-800">Pipeline Kriptografi Otomatis saat Unggah:</p>
                        <p>1. Menghitung hash <strong>SHA-256</strong> &amp; <strong>pHash</strong> dari berkas asli.</p>
                        <p>2. Menandatangani hash + metadata menggunakan kunci privat <strong>Ed25519</strong> fotografer.</p>
                        <p>3. Mengenkripsi foto resolusi penuh dengan <strong>AES-256-GCM</strong> (DEK unik per foto, dibungkus Master Key).</p>
                        <p>4. Membuat pratinjau resolusi rendah dengan watermark kasat mata untuk galeri publik.</p>
                    </div>

                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                        <span>Enkripsi &amp; Terbitkan ke Galeri</span>
                    </button>
                </form>
            </section>
