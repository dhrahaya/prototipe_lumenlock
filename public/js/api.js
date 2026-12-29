async function api(url, method = 'GET', body) {
    const form = body instanceof FormData;
    const headers = { Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content };
    if (body && !form) headers['Content-Type'] = 'application/json';
    const res = await fetch(url, { method, headers, body: form ? body : body && JSON.stringify(body) });
    const data = await res.json().catch(() => ({}));
    if (res.status === 413) throw new Error('Berkas terlalu besar untuk PHP (cek post_max_size)');
    if (res.status === 419) throw new Error('Sesi habis, muat ulang halaman');
    if (!res.ok) throw new Error(data.message || 'Server error ' + res.status);
    return data;
}
async function sync() {
    const s = await api('/state');
    for (const [list, fresh] of [[users, s.users], [photos, s.photos], [purchased, s.purchased]]) list.splice(0, list.length, ...fresh);
    selectedPhoto = photos.find(p => p.id === selectedPhoto?.id && p.status === 'tersedia') || photos.find(p => p.status === 'tersedia') || null;
    renderGallery(activeCat, $('search-photo').value);
    renderDetail();
    if (window.renderDownloads) renderDownloads();
    if (window.renderManage) renderManage();
    icons();
}
async function act(fn, msg) {
    try { await fn(); closeModal(); await sync(); showToast(msg); } catch (e) { showToast(e.message); }
}
// Halaman pembeli tidak punya modul penjual dan sebaliknya
window.renderDownloads ??= () => {};
window.renderManage ??= () => {};
window.addEventListener('DOMContentLoaded', () => {
    $('btn-logout')?.addEventListener('click', async () => { await api('/logout', 'POST'); location.href = '/'; });
});
window.renderLeakOptions = () => {};
