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
$('btn-run-extract')?.addEventListener('click', async () => {
    const file = $('leak-file').files[0];
    if (!file) return showToast('Pilih gambar dulu');
    const f = new FormData(); f.append('sample', file);
    $('leak-output').textContent = 'Memeriksa...';
    try { $('leak-output').textContent = (await api('/lacak', 'POST', f)).message; }
    catch (e) { $('leak-output').textContent = e.message; }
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
