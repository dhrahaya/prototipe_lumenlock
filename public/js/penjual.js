// ===== Kelola foto (penjual) =====
        function renderManage() {
            if (!currentUser || currentUser.role !== 'seller') return;
            const mine = photos.filter(p => p.sellerId === currentUser.id);
            $('manage-list').innerHTML = mine.length ? mine.map(p => {
                const sold = p.status === 'terjual';
                const owner = sold ? users.find(u => u.id === p.ownerId) : null;
                return `
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-14 h-14 rounded-lg ${p.img ? '' : 'bg-gradient-to-br ' + p.grad} shrink-0" ${imgStyle(p)}></div>
                <div>
                    <h3 class="font-bold text-slate-900 text-sm">${esc(p.title)}</h3>
                    <p class="text-xs text-slate-500">${formatRp(p.price)} &bull; ${esc(p.cat)}</p>
                    ${sold ? `<span class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded-full bg-slate-200 text-slate-700 text-[11px] font-semibold"><i data-lucide="lock" class="w-3 h-3"></i> Terjual, milik ${esc(owner ? owner.name : '-')} (tidak dapat diubah)</span>`
                            : '<span class="inline-flex mt-1 px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-semibold">Tersedia di katalog</span>'}
                </div>
            </div>
                ${sold ? '' : `<div class="flex gap-2 shrink-0">
                    <button type="button" data-edit-id="${p.id}" class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">Edit</button>
                    <button type="button" data-del-id="${p.id}" class="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-700 hover:bg-rose-50 text-xs font-semibold">Hapus</button>
            </div>`}
        </div>`;
            }).join('') : '<div class="bg-white border border-dashed border-slate-300 rounded-2xl p-8 text-center text-sm text-slate-500">Anda belum mengunggah foto. Buka Studio Fotografer untuk mulai.</div>';

            const sales = mine.filter(p => p.status === 'terjual');
            $('sales-body').innerHTML = sales.length ? sales.map(p => {
                const owner = users.find(u => u.id === p.ownerId);
                return `<tr><td class="px-3 py-2 font-mono">${p.txId}</td><td class="px-3 py-2">${esc(p.title)}</td><td class="px-3 py-2">${esc(owner ? owner.name : '-')}</td><td class="px-3 py-2 font-semibold">${formatRp(p.price)}</td></tr>`;
            }).join('') : '<tr><td colspan="4" class="px-3 py-4 text-center text-slate-500">Belum ada foto yang terjual.</td></tr>';
            icons();
        }

        function ownPhotoOrDeny(id) {
            const p = photos.find(x => x.id === id);
            if (role() !== 'seller' || !p || p.sellerId !== currentUser.id) { showToast('Akses ditolak: hanya pemilik foto yang boleh mengubahnya'); return null; }
            if (p.status === 'terjual') { showToast('Foto sudah terjual dan menjadi hak milik pembeli'); return null; }
            return p;
        }

        function openEdit(id) {
            const p = ownPhotoOrDeny(id);
            if (!p) return;
            showModal(`
        <form id="edit-form" class="space-y-4">
            <h3 id="modal-title" class="text-base font-bold text-slate-900">Edit foto</h3>
            <div><label for="ed-title" class="block text-xs font-semibold text-slate-700 mb-1">Judul</label><input id="ed-title" type="text" value="${esc(p.title)}" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm" required /></div>
            <div><label for="ed-desc" class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi</label><textarea id="ed-desc" rows="3" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">${esc(p.desc || '')}</textarea></div>
            <div><label for="ed-price" class="block text-xs font-semibold text-slate-700 mb-1">Harga lisensi (Rp)</label><input id="ed-price" type="number" min="10000" step="5000" value="${p.price}" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm" required /></div>
        <div class="flex gap-2 justify-end">
            <button type="button" id="ed-cancel" class="px-4 py-2 rounded-lg text-slate-600 hover:bg-slate-100 text-sm font-medium">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold">Simpan perubahan</button>
        </div>
        </form>`);
            $('ed-cancel').onclick = closeModal;
            $('edit-form').onsubmit = (e) => {
                e.preventDefault();
                act(() => api(`/foto/${id}`, 'PUT', { title: $('ed-title').value, desc: $('ed-desc').value, price: $('ed-price').value }), 'Perubahan foto disimpan');
            };
        }

function openDelete(id) {
            const p = ownPhotoOrDeny(id);
            if (!p) return;
            showModal(`
        <div class="space-y-4">
            <h3 id="modal-title" class="text-base font-bold text-slate-900">Hapus foto?</h3>
            <p class="text-sm text-slate-600">&quot;${esc(p.title)}&quot; akan dihapus dari katalog beserta berkas terenkripsinya. Tindakan ini tidak dapat dibatalkan.</p>
        <div class="flex gap-2 justify-end">
            <button type="button" id="del-cancel" class="px-4 py-2 rounded-lg text-slate-600 hover:bg-slate-100 text-sm font-medium">Batal</button>
            <button type="button" id="del-ok" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold">Hapus foto</button>
        </div>
        </div>`);
            $('del-cancel').onclick = closeModal;
            $('del-ok').onclick = () => act(() => api(`/foto/${id}`, 'DELETE'), 'Foto dihapus');
        }
