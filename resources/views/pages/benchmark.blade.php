<section id="page-benchmark" class="page-sec hidden space-y-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Rencana Pengujian Ketahanan Watermark</h2>
                    <p class="text-sm text-slate-500">Target metrik keterbacaan watermark tak kasat mata (DWT/DCT) terhadap berbagai jenis serangan umum.</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                        <h3 class="text-sm font-bold text-slate-900 mb-3">Target Keterbacaan Ekstraksi (%)</h3>
                        <div class="relative h-64">
                            <canvas id="chartBenchmark"></canvas>
                        </div>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm overflow-x-auto">
                        <h3 class="text-sm font-bold text-slate-900 mb-3">Matriks Skenario Pengujian</h3>
                        <table class="w-full text-left border-collapse text-xs sm:text-sm">
                            <thead>
                                <tr class="bg-slate-100 text-slate-700">
                                    <th class="px-3 py-2 font-semibold">Jenis Serangan</th>
                                    <th class="px-3 py-2 font-semibold">Parameter Uji</th>
                                    <th class="px-3 py-2 font-semibold">Target</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                <tr>
                                    <td class="px-3 py-2 font-medium">Kompresi JPEG</td>
                                    <td class="px-3 py-2">Kualitas 85%, 70%, 50%</td>
                                    <td class="px-3 py-2 text-emerald-700 font-semibold">Terbaca &amp; HMAC Valid</td>
                                </tr>
                                <tr>
                                    <td class="px-3 py-2 font-medium">Resize</td>
                                    <td class="px-3 py-2">Skala 75% &amp; 50%</td>
                                    <td class="px-3 py-2 text-emerald-700 font-semibold">Terbaca + Cocok pHash</td>
                                </tr>
                                <tr>
                                    <td class="px-3 py-2 font-medium">Cropping</td>
                                    <td class="px-3 py-2">Potong tepi 10%&ndash;20%</td>
                                    <td class="px-3 py-2 text-emerald-700 font-semibold">Terbaca Parsial/Penuh</td>
                                </tr>
                                <tr>
                                    <td class="px-3 py-2 font-medium">Screenshot</td>
                                    <td class="px-3 py-2">Tangkapan layar desktop/HP</td>
                                    <td class="px-3 py-2 text-amber-700 font-semibold">Uji Keterbatasan Analog</td>
                                </tr>
                                <tr>
                                    <td class="px-3 py-2 font-medium">AI Inpainting</td>
                                    <td class="px-3 py-2">Hapus watermark kasat mata</td>
                                    <td class="px-3 py-2 text-emerald-700 font-semibold">Watermark Tak Kasat Tetap Utuh</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
