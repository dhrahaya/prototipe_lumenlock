// ===== Pembayaran QRIS (simulasi) =====
        function qrSvg(seed) {
            const n = 25;
            let s = 0;
            for (const ch of seed) s = (s * 31 + ch.charCodeAt(0)) >>> 0;
            const rnd = () => { s ^= s << 13; s >>>= 0; s ^= s >> 17; s ^= s << 5; s >>>= 0; return s / 4294967296; };
            const corner = (x, y) => [[0, 0], [n - 7, 0], [0, n - 7]].find(([ox, oy]) => x >= ox - 1 && x <= ox + 7 && y >= oy - 1 && y <= oy + 7);
            let rects = '';
            for (let y = 0; y < n; y++) {
                for (let x = 0; x < n; x++) {
                    const c = corner(x, y);
                    let dark;
                    if (c) {
                        const dx = x - c[0], dy = y - c[1];
                        if (dx < 0 || dy < 0 || dx > 6 || dy > 6) dark = false;
                        else { const d = Math.max(Math.abs(dx - 3), Math.abs(dy - 3)); dark = d === 3 || d <= 1; }
                    } else dark = rnd() > 0.52;
                    if (dark) rects += `<rect x="${x}" y="${y}" width="1" height="1"/>`;
                }
            }
            return `<svg viewBox="-1 -1 ${n + 2} ${n + 2}" class="w-full h-full" role="img" aria-label="Kode QRIS simulasi"><rect x="-1" y="-1" width="${n + 2}" height="${n + 2}" fill="#fff"/><g fill="#0f172a">${rects}</g></svg>`;
        }

        function openQris(photo) {
            const sess = {
                photo,
                txId: 'TX-2026-' + String(txCounter + 1).padStart(4, '0'),
                ref: 'QR' + randHex(4).toUpperCase(),
                left: 300,
                status: 'pending'
            };
            sess.sig = fakeHmac(sess.ref + '|' + photo.price);
            showModal(`
        <div class="space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 id="modal-title" class="text-base font-bold text-slate-900">Bayar dengan QRIS</h3>
                    <p class="text-xs text-slate-500">${esc(photo.title)}</p>
                </div>
                <span id="qris-status" class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Menunggu pembayaran</span>
            </div>
            <div id="qris-box" class="mx-auto w-48 h-48 p-2 border border-slate-200 rounded-xl bg-white">${qrSvg(sess.ref)}</div>
            <div class="text-center space-y-0.5">
                <p class="text-2xl font-extrabold text-slate-900">${formatRp(photo.price)}</p>
                <p class="text-xs text-slate-500">qris_ref: <span class="font-mono">${sess.ref}</span> &bull; Berlaku <span id="qris-timer" class="font-semibold text-amber-700">05:00</span></p>
        </div>
        <div id="qris-log" class="hidden text-xs font-mono bg-slate-50 border border-slate-200 rounded-xl p-3 space-y-1"></div>
            <div id="qris-actions" class="space-y-2">
                <button id="qris-pay" type="button" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">Simulasikan pembayaran berhasil</button>
                <button id="qris-forge" type="button" class="w-full py-2 rounded-xl border border-rose-200 text-rose-700 hover:bg-rose-50 text-xs font-semibold">Simulasikan callback palsu (HMAC salah)</button>
                <button id="qris-cancel" type="button" class="w-full py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-sm font-medium">Batalkan</button>
            </div>
        </div>`);

        const log = (txt, ok) => {
            const el = $('qris-log');
            el.classList.remove('hidden');
            el.insertAdjacentHTML('beforeend', `<p class="${ok ? 'text-emerald-700' : 'text-rose-700'}">${ok ? '&#10003;' : '&#10007;'} ${txt}</p>`);
        };
        const setStatus = (txt, cls) => { const s = $('qris-status'); s.textContent = txt; s.className = 'px-2 py-0.5 rounded-full text-xs font-semibold ' + cls; };

        clearInterval(qrisTimer);
        qrisTimer = setInterval(() => {
            if (sess.status !== 'pending') return;
            const timerEl = $('qris-timer');
            if (!timerEl) { clearInterval(qrisTimer); qrisTimer = null; return; }
            sess.left--;
            const m = String(Math.floor(Math.max(0, sess.left) / 60)).padStart(2, '0');
            const sec = String(Math.max(0, sess.left) % 60).padStart(2, '0');
            timerEl.textContent = m + ':' + sec;
            if (sess.left <= 0) {
                sess.status = 'expired';
                clearInterval(qrisTimer);
                qrisTimer = null;
                setStatus('Kedaluwarsa', 'bg-slate-200 text-slate-700');
                $('qris-box').classList.add('opacity-30');
                $('qris-actions').innerHTML = '<button id="qris-renew" type="button" class="w-full py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold">Buat kode baru</button><button id="qris-close" type="button" class="w-full py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-sm font-medium">Tutup</button>';
                $('qris-renew').onclick = () => openQris(photo);
                $('qris-close').onclick = closeModal;
            }
        }, 1000);

        $('qris-cancel').onclick = closeModal;

        $('qris-forge').onclick = () => {
            log('Callback diterima dari penyedia QRIS', true);
            log('Tanda tangan HMAC callback tidak cocok: callback ditolak, status tetap pending', false);
            showToast('Callback palsu ditolak');
        };

        $('qris-pay').onclick = async () => {
            if (sess.status !== 'pending') return;
            if (role() !== 'buyer') { showToast('Akses ditolak: hanya pembeli yang boleh membeli'); return; }
            if (photo.status !== 'tersedia') { log('Foto sudah terjual kepada pembeli lain', false); return; }
            const received = fakeHmac(sess.ref + '|' + photo.price);
            log('Callback diterima dari penyedia QRIS', true);
            if (received !== sess.sig) { log('HMAC callback tidak valid', false); return; }
            log('Tanda tangan HMAC callback valid', true);
            log('Nominal ' + formatRp(photo.price) + ' dan qris_ref cocok', true);
            try { await api(`/beli/${photo.id}`, 'POST'); } catch (e) { log(esc(e.message), false); return; }
                sess.status = 'paid';
                clearInterval(qrisTimer);
                setStatus('Lunas', 'bg-emerald-100 text-emerald-800');
                await sync(); closeModal(); showToast('Pembayaran lunas. Foto kini milik Anda'); navigateTo('downloads');
            };
        }

        // ===== Foto Saya (pembeli) =====
        function startDownloadTicker() {
            clearInterval(downloadTicker);
            if (!currentUser || currentUser.role !== 'buyer') return;
            downloadTicker = setInterval(() => {
                const page = $('page-downloads');
                if (!page || page.classList.contains('hidden')) return;
                document.querySelectorAll('[data-exp-tx]').forEach(el => {
                    const item = purchased.find(x => x.txId === el.dataset.expTx);
                    if (!item) return;
                    const sec = remainingSec(item);
                    el.textContent = sec > 0 ? `Masa berlaku tautan: ${sec} detik tersisa` : 'Tautan kedaluwarsa — perpanjang token HMAC untuk mengunduh';
                    el.className = sec > 0 ? 'text-xs text-amber-700 font-medium' : 'text-xs text-rose-700 font-medium';
                });
            }, 1000);
        }

        function renderDownloads() {
            const list = $('downloads-list');
            if (!list) return;
            const mine = currentUser && currentUser.role === 'buyer' ? purchased.filter(x => x.buyerId === currentUser.id) : [];
            $('purchased-count').textContent = mine.length;
            if (!mine.length) {
                list.innerHTML = '<div class="bg-white border border-dashed border-slate-300 rounded-2xl p-8 text-center text-sm text-slate-500">Anda belum memiliki foto. Foto yang dibeli akan muncul di sini.</div>';
                return;
            }
            list.innerHTML = mine.map(item => {
                const p = photos.find(x => x.id === item.photoId);
                if (!p) return '';
                const sec = remainingSec(item);
                return `
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2 py-0.5 rounded bg-slate-900 text-white text-xs font-mono font-bold">${esc(item.txId)}</span>
                    <h3 class="font-bold text-slate-900 text-sm">${esc(p.title)}</h3>
                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-semibold">Hak milik Anda</span>
                </div>
                <p class="text-xs text-slate-500">Watermark DWT/DCT disisipkan &bull; Token HMAC: <code class="bg-slate-100 px-1 rounded">${esc(item.hmacToken)}</code></p>
                <p data-exp-tx="${esc(item.txId)}" class="text-xs ${sec > 0 ? 'text-amber-700' : 'text-rose-700'} font-medium">${sec > 0 ? `Masa berlaku tautan: ${sec} detik tersisa` : 'Tautan kedaluwarsa — perpanjang token HMAC untuk mengunduh'}</p>
            </div>
            <div class="flex gap-2 shrink-0">
                ${sec > 0
                    ? `<button type="button" data-dl-tx="${esc(item.txId)}" class="dl-btn px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">Unduh Foto Asli (Dekripsi)</button>`
                    : `<button type="button" data-renew-tx="${esc(item.txId)}" class="renew-btn px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">Perpanjang Token</button>`}
            </div>
        </div>`;
            }).join('');
            startDownloadTicker();
        }

        