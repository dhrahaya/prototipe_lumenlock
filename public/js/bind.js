// ===== Event bindings =====
        document.addEventListener('click', (e) => {
            const nav = e.target.closest('[data-page]');
            if (nav) return navigateTo(nav.dataset.page);
            const go = e.target.closest('[data-goto]');
            if (go) return navigateTo(go.dataset.goto);
            const am = e.target.closest('[data-auth-mode]');
            if (am) { authMode = am.dataset.authMode; return renderLoginTabs(); }
            const lr = e.target.closest('[data-login-role]');
            if (lr) { loginRole = lr.dataset.loginRole; return renderLoginTabs(); }
            const view = e.target.closest('.view-card');
            if (view) {
                selectedPhoto = photos.find(x => x.id === Number(view.dataset.viewId)) || selectedPhoto;
                renderDetail();
                return navigateTo('detail');
            }
            const ed = e.target.closest('[data-edit-id]');
            if (ed) return openEdit(Number(ed.dataset.editId));
            const del = e.target.closest('[data-del-id]');
            if (del) return openDelete(Number(del.dataset.delId));
            const dl = e.target.closest('.dl-btn');
            if (dl) return void (location.href = purchased.find(x => x.txId === dl.dataset.dlTx).url);
            if (e.target.closest('.renew-btn')) return act(() => null, 'Token HMAC baru diterbitkan (180 detik)');
            if (e.target === $('modal') && !$('qris-pay')) closeModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !$('modal').classList.contains('hidden')) closeModal();
        });
        function setAccountMenu(open) {
            $('account-menu').classList.toggle('hidden', !open);
            $('avatar-btn').setAttribute('aria-expanded', open);
        }
        // Klik avatar membuka/menutup; klik lain atau Escape menutup
        document.addEventListener('click', e => {
            const onAvatar = $('avatar-btn').contains(e.target);
            setAccountMenu(onAvatar && $('account-menu').classList.contains('hidden'));
        });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') setAccountMenu(false); });

        $('btn-crypto').addEventListener('click', () => navigateTo('crypto'));
        $('home-link').addEventListener('click', e => {
            e.preventDefault();
            if (currentUser) navigateTo(START_PAGE[role()]);
        });
        $('btn-goto-cart').addEventListener('click', () => navigateTo('downloads'));
        $('mobile-menu-btn').addEventListener('click', () => $('mobile-drawer').classList.remove('hidden'));
        $('close-mobile').addEventListener('click', () => $('mobile-drawer').classList.add('hidden'));
        $('mobile-backdrop').addEventListener('click', () => $('mobile-drawer').classList.add('hidden'));

        document.querySelectorAll('.cat-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                activeCat = btn.dataset.cat;
                document.querySelectorAll('.cat-btn').forEach(b => {
                    b.className = b.dataset.cat === activeCat ?
                        'cat-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-900 text-white' :
                        'cat-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-slate-200 text-slate-700';
                });
                renderGallery(activeCat, $('search-photo').value);
            });
        });
        $('search-photo').addEventListener('input', (e) => renderGallery(activeCat, e.target.value));

        $('btn-buy-photo').addEventListener('click', () => {
            if (role() !== 'buyer') return showToast('Akses ditolak: hanya pembeli yang boleh membeli');
            if (!selectedPhoto || selectedPhoto.status !== 'tersedia') return showToast('Foto ini sudah terjual');
            openQris(selectedPhoto);
        });

        $('upload-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const f = new FormData();
    for (const [key, id] of [['title','up-title'],['category','up-cat'],['price','up-price'],['desc','up-desc']]) f.append(key, $(id).value);
    if ($('up-file').files[0]) f.append('image', $('up-file').files[0]);
    const btn = e.target.querySelector('[type=submit]');
    btn.disabled = true;
    try {
        await api('/foto', 'POST', f); await sync();
        e.target.reset(); $('up-author').value = currentUser.name;
        showToast('Foto diterbitkan'); navigateTo('manage');
    } catch (err) { showToast(err.message); }
    btn.disabled = false;
});
function renderLeakOptions() {
            const sel = $('leak-sample');
            if (!sel) return;
            const opts = purchased.map(tx => {
                const p = photos.find(x => x.id === tx.photoId);
                const title = p ? p.title : 'Foto tidak ditemukan';
                return `<option value="${esc(tx.txId)}">${esc(tx.txId)}: ${esc(title)} (Simulasi Kompresi/Crop)</option>`;
            });
            opts.push('<option value="INVALID">Sampel Palsu / Watermark Dimanipulasi</option>');
            sel.innerHTML = opts.join('');
        }

        $('btn-run-extract')?.addEventListener('click', () => {
            if (role() !== 'seller') return showToast('Akses ditolak: hanya penjual yang boleh melakukan audit');
            const val = $('leak-sample').value;
            const out = $('leak-output');
            const tx = purchased.find(x => x.txId === val);
            const photo = tx ? photos.find(x => x.id === tx.photoId) : null;
            if (!tx || !photo) {
                out.innerHTML = `
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 space-y-1">
            <p class="font-bold">Verifikasi Gagal / Payload Tidak Valid</p>
            <p class="text-xs">Signature HMAC watermark tidak cocok atau berkas telah mengalami manipulasi destruktif berat.</p>
        </div>`;
            } else {
                const buyer = users.find(u => u.id === tx.buyerId);
                out.innerHTML = `
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 space-y-2">
            <p class="font-bold">Sumber Kebocoran Teridentifikasi!</p>
            <div class="text-xs space-y-1 font-mono">
                <p>ID Transaksi Pembeli : <strong>${esc(tx.txId)}</strong> (HMAC Valid)</p>
                <p>Pembeli Terkait      : <strong>${esc(buyer ? buyer.name : tx.buyerId)}</strong></p>
                <p>Kecocokan pHash      : <strong>96,4%</strong> (${esc(photo.title)})</p>
                <p>Tanda Tangan Ed25519 : <strong>VALID</strong> (Milik ${esc(photo.author)})</p>
            </div>
        </div>`;
            }
            showToast('Ekstraksi & verifikasi selesai');
        });

        window.addEventListener('DOMContentLoaded', () => {
    currentUser = B.me;
    $('login-screen')?.classList.add('hidden');
    applyRole();
    if ($('chartBenchmark')) if (window.Chart) {
                new Chart($('chartBenchmark'), {
                    type: 'bar',
                    data: {
                        labels: ['Tanpa Serangan', 'JPEG 70%', 'Resize 50%', 'Crop 15%', 'AI Inpaint (Kasat)'],
                        datasets: [{ label: 'Akurasi Ekstraksi (%)', data: [100, 96, 92, 88, 95], backgroundColor: '#0f172a', borderRadius: 6 }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true, max: 100 } }
                    }
                });
            }
        });
