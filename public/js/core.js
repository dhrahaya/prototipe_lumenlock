
        // ===== Data demo (disimpan di memori; sebagai pengganti basis data) =====
        const B = window.BOOT;
const users = B ? B.users : [{u:'pembeli01',p:'pembeli123',role:'buyer',demo:true},{u:'raffiano',p:'penjual123',role:'seller',demo:true}];
const ROLE_LABEL = { buyer: 'Pembeli', seller: 'Penjual' };
        const ROLE_DESC = {
            buyer: 'Pembeli hanya dapat melihat katalog dan membeli foto.',
            seller: 'Penjual dapat mengunggah, mengedit, dan menghapus foto miliknya yang belum terjual, serta melacak kebocoran dan menjalankan uji ketahanan watermark.'
        };
        const PAGES = {
            gallery: { label: 'Galeri & Katalog Foto', icon: 'images' },
            detail: { label: 'Detail & Beli Foto', icon: 'shopping-bag' },
            upload: { label: 'Studio Fotografer', icon: 'upload-cloud' },
            downloads: { label: 'Foto Saya & Unduhan HMAC', icon: 'key-round' },
            leak: { label: 'Lacak Kebocoran', icon: 'scan-search' },
            benchmark: { label: 'Uji Ketahanan', icon: 'bar-chart-3' },
            manage: { label: 'Kelola Foto & Penjualan', icon: 'layout-list' }
        };
        // Kontrol akses berbasis peran (RBAC)
        const ALLOWED = {
            buyer: ['gallery', 'detail', 'downloads'],
            seller: ['gallery', 'detail', 'upload', 'manage', 'leak', 'benchmark']
        };
        const START_PAGE = { buyer: 'gallery', seller: 'manage' };

        const imgStyle = (p) => p.img ? `style="background-image:url('${esc(p.img)}');background-size:cover;background-position:center"` : '';

        const photos = B ? B.photos : [];
const purchased = B ? B.purchased : [];

let currentUser = null;
        let loginRole = 'buyer';
        let authMode = 'login';
        let selectedPhoto = photos.find(p => p.status === 'tersedia') || null;
        let activeCat = 'Semua';
        let txCounter = 891;
        let qrisTimer = null;
        let qrisRedirectTimer = null;
        let downloadTicker = null;

        // ===== Utilitas =====
        const $ = (id) => document.getElementById(id);
        function esc(s) {
            return String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        }
        function formatRp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }
        function icons() { if (window.lucide) lucide.createIcons(); }
        function randHex(bytesLen) {
            const buf = new Uint8Array(bytesLen);
            if (window.crypto && crypto.getRandomValues) {
                crypto.getRandomValues(buf);
            } else {
                for (let i = 0; i < bytesLen; i++) buf[i] = Math.floor(Math.random() * 256);
            }
            return Array.from(buf, b => b.toString(16).padStart(2, '0')).join('');
        }
        async function sha256Short(arrayBuffer) {
            if (window.crypto && crypto.subtle) {
                const digest = await crypto.subtle.digest('SHA-256', arrayBuffer);
                const hex = Array.from(new Uint8Array(digest), b => b.toString(16).padStart(2, '0')).join('');
                return hex.slice(0, 8) + '...' + hex.slice(-4);
            }
            return randHex(4) + '...' + randHex(2);
        }
        function fakeHmac(msg) {
            let h = 5381;
            for (let i = 0; i < msg.length; i++) h = ((h * 33) ^ msg.charCodeAt(i)) >>> 0;
            let h2 = 2166136261;
            for (let i = 0; i < msg.length; i++) { h2 ^= msg.charCodeAt(i); h2 = Math.imul(h2, 16777619) >>> 0; }
            return h.toString(16).padStart(8, '0') + h2.toString(16).padStart(8, '0');
        }
        function remainingSec(item) {
            return Math.max(0, Math.ceil((item.expiresAt - Date.now()) / 1000));
        }
        function showToast(msg) {
            const t = $('toast');
            $('toast-msg').textContent = msg;
            t.classList.remove('hidden');
            t.classList.add('flex');
            clearTimeout(showToast._t);
            showToast._t = setTimeout(() => { t.classList.add('hidden'); t.classList.remove('flex'); }, 2800);
        }
        function showModal(html) {
            $('modal-body').innerHTML = html;
            $('modal').classList.remove('hidden');
            $('modal').classList.add('flex');
            icons();
        }
        function closeModal() {
            clearInterval(qrisTimer);
            clearTimeout(qrisRedirectTimer);
            qrisTimer = null;
            qrisRedirectTimer = null;
            $('modal').classList.add('hidden');
            $('modal').classList.remove('flex');
        }
        const role = () => currentUser ? currentUser.role : null;

        // ===== Login & RBAC =====
        const REG_FIELDS = {
            buyer: [
                { k: 'name', label: 'Nama lengkap', type: 'text', ph: 'Nama sesuai identitas' },
                { k: 'email', label: 'Email', type: 'email', ph: 'nama@email.com' },
                { k: 'phone', label: 'Nomor HP', type: 'tel', ph: '08xxxxxxxxxx' }
            ],
            seller: [
                { k: 'name', label: 'Nama fotografer (tampil di katalog)', type: 'text', ph: 'Nama yang tampil di foto' },
                { k: 'email', label: 'Email', type: 'email', ph: 'nama@email.com' },
                { k: 'phone', label: 'Nomor HP', type: 'tel', ph: '08xxxxxxxxxx' },
                { k: 'city', label: 'Kota domisili', type: 'text', ph: 'Contoh: Semarang' },
                { k: 'merchant', label: 'Nama merchant QRIS penerima pembayaran', type: 'text', ph: 'Nama toko/usaha pada QRIS Anda' },
                { k: 'portfolio', label: 'Tautan portofolio (opsional)', type: 'url', ph: 'https://', optional: true }
            ]
        };
        const REG_AGREE = {
            buyer: 'Saya memahami foto hanya boleh dipakai sesuai lisensi dan setiap salinan memuat watermark tak kasat mata berisi ID transaksi saya.',
            seller: 'Saya pemilik hak cipta foto yang akan saya unggah dan setuju kunci Ed25519 dibuat otomatis untuk menandatangani foto saya.'
        };

        function inputHtml(id, label, type, ph, optional) {
            return `<div><label for="${id}" class="block text-xs font-semibold text-slate-700 mb-1">${label}</label><input id="${id}" type="${type}" placeholder="${ph || ''}" ${optional ? '' : 'required'} class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm" /></div>`;
        }

        function renderLoginTabs() {
            const isLogin = authMode === 'login';
            $('auth-mode').innerHTML = [['login', 'Masuk'], ['register', 'Daftar']].map(([k, t]) => `
        <button type="button" data-auth-mode="${k}" class="pb-2.5 -mb-px border-b-2 ${authMode === k ? 'border-slate-900 text-slate-900' : 'border-transparent text-slate-400 hover:text-slate-700'}">${t}</button>`).join('');
            $('auth-title').textContent = isLogin ? 'Masuk ke akun Anda' : 'Buat akun baru';
            $('login-tabs').innerHTML = ['buyer', 'seller'].map(r => `
        <button type="button" data-login-role="${r}" class="py-2 rounded-lg ${r === loginRole ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-800'}">${ROLE_LABEL[r]}</button>`).join('');
            $('login-desc').textContent = ROLE_DESC[loginRole];
            $('login-form').classList.toggle('hidden', !isLogin);
            $('register-form').classList.toggle('hidden', isLogin);
            $('login-error').classList.add('hidden');
            $('reg-error').classList.add('hidden');
            if (isLogin) {
                const demo = users.find(x => x.role === loginRole && x.demo);
                $('login-user').value = demo.u;
                $('login-pass').value = demo.p;
            } else {
                $('auth-info').classList.add('hidden');
                $('reg-fields').innerHTML =
                    REG_FIELDS[loginRole].map(f => inputHtml('reg-' + f.k, f.label, f.type, f.ph, f.optional)).join('') +
                    inputHtml('reg-user', 'Nama pengguna', 'text', 'Huruf kecil dan angka, minimal 4 karakter') +
                    inputHtml('reg-pass', 'Kata sandi', 'password', 'Minimal 8 karakter') +
                    inputHtml('reg-pass2', 'Ulangi kata sandi', 'password', '') +
                    `<label class="flex items-start gap-2 text-xs text-slate-600"><input id="reg-agree" type="checkbox" class="mt-0.5" /><span>${REG_AGREE[loginRole]}</span></label>`;
                $('reg-submit').textContent = loginRole === 'seller' ? 'Daftar sebagai penjual' : 'Daftar sebagai pembeli';
            }
        }

        function doRegister(e) {
            e.preventDefault();
            const err = (t) => { $('reg-error').textContent = t; $('reg-error').classList.remove('hidden'); };
            const v = (id) => $(id).value.trim();
            const uname = v('reg-user').toLowerCase();
            if (!/^[a-z0-9]{4,}$/.test(uname)) return err('Nama pengguna minimal 4 karakter, hanya huruf kecil dan angka.');
            if (users.some(x => x.u === uname)) return err('Nama pengguna sudah dipakai. Pilih yang lain.');
            const regEmail = v('reg-email').toLowerCase();
            if (users.some(x => x.email && x.email.toLowerCase() === regEmail)) return err('Email sudah terdaftar. Gunakan email lain.');
            if ($('reg-pass').value.length < 8) return err('Kata sandi minimal 8 karakter.');
            if ($('reg-pass').value !== $('reg-pass2').value) return err('Ulangi kata sandi tidak sama.');
            if (!$('reg-agree').checked) return err('Centang pernyataan persetujuan untuk melanjutkan.');
            const count = users.filter(x => x.role === loginRole).length + 1;
            const user = { u: uname, p: $('reg-pass').value, role: loginRole, id: (loginRole === 'seller' ? 'S' : 'B') + (100 + count) };
            REG_FIELDS[loginRole].forEach(f => { user[f.k] = v('reg-' + f.k); });
            if (loginRole === 'buyer') user.name = user.name + ' (#' + user.id + ')';
            let info = 'Akun ' + ROLE_LABEL[loginRole].toLowerCase() + ' berhasil dibuat. Silakan masuk.';
            if (loginRole === 'seller') {
                user.pubKey = 'ed25519:' + fakeHmac(uname + Date.now()) + fakeHmac(uname + 'pub').slice(0, 8);
                info += ' Kunci publik Ed25519 Anda: ' + user.pubKey + '...';
            }
            users.push(user);
            authMode = 'login';
            renderLoginTabs();
            $('login-user').value = uname;
            $('login-pass').value = '';
            $('auth-info').textContent = info;
            $('auth-info').classList.remove('hidden');
            $('login-pass').focus();
        }

        function doLogin(e) {
            e.preventDefault();
            const u = $('login-user').value.trim();
            const p = $('login-pass').value;
            const found = users.find(x => x.u === u && x.p === p && x.role === loginRole);
            if (!found) {
                $('login-error').textContent = 'Nama pengguna atau kata sandi salah, atau akun ini bukan akun ' + ROLE_LABEL[loginRole].toLowerCase() + '.';
                $('login-error').classList.remove('hidden');
                return;
            }
            currentUser = found;
            $('auth-info').classList.add('hidden');
            $('login-screen').classList.add('hidden');
            applyRole();
            showToast('Masuk sebagai ' + found.name + ' (' + ROLE_LABEL[found.role] + ')');
        }

        function resetFilters() {
            activeCat = 'Semua';
            $('search-photo').value = '';
            document.querySelectorAll('.cat-btn').forEach(b => {
                b.className = b.dataset.cat === activeCat ?
                    'cat-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-900 text-white' :
                    'cat-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-slate-200 text-slate-700';
            });
        }

        function doLogout() {
            closeModal();
            clearInterval(downloadTicker);
            downloadTicker = null;
            currentUser = null;
            resetFilters();
            $('login-screen').classList.remove('hidden');
            authMode = 'login';
            renderLoginTabs();
        }

        function navButton(key, cls) {
            const pg = PAGES[key];
            if (cls === 'nav-btn') {
                return `<button type="button" data-page="${key}" class="nav-btn flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700 text-left transition"><i data-lucide="${pg.icon}" class="w-4 h-4 shrink-0"></i><span>${pg.label}</span></button>`;
            }
            return `<button type="button" data-page="${key}" class="nav-btn-m px-3 py-2 rounded-lg text-sm font-medium text-slate-700 text-left">${pg.label}</button>`;
        }

        function applyRole() {
            const r = role();
            $('user-name').textContent = currentUser.name;
            $('avatar-initial').textContent = currentUser.name.trim().charAt(0);
            $('avatar-name').textContent = currentUser.name;
            $('user-role').textContent = ROLE_LABEL[r];
            $('side-role-label').textContent = ROLE_LABEL[r];
            $('side-nav').innerHTML = ALLOWED[r].map(k => navButton(k, 'nav-btn')).join('');
            $('drawer-nav').innerHTML = ALLOWED[r].map(k => navButton(k, 'nav-btn-m')).join('');
            document.querySelectorAll('[data-roles]').forEach(el => el.classList.toggle('hidden', el.dataset.roles !== r));
            if ($('up-author')) $('up-author').value = r === 'seller' ? currentUser.name : '';
            selectedPhoto = photos.find(p => p.status === 'tersedia') || null;
            renderGallery(activeCat, $('search-photo').value);
            renderDetail();
            renderDownloads();
            renderManage();
            renderLeakOptions();
            icons();
            navigateTo(START_PAGE[r], true);
        }

        function navigateTo(pageId, force) {
            if (!currentUser) return;
            if (pageId !== 'crypto' && !ALLOWED[role()].includes(pageId)) {
                showToast('Akses ditolak (403): peran ' + ROLE_LABEL[role()] + ' tidak boleh membuka halaman ini');
                return;
            }
            if (pageId === 'detail' && !selectedPhoto) {
                showToast('Pilih foto dari katalog terlebih dahulu');
                pageId = 'gallery';
            }
            document.querySelectorAll('.page-sec').forEach(s => s.classList.add('hidden'));
            const target = $('page-' + pageId);
            if (target) target.classList.remove('hidden');
            document.querySelectorAll('.nav-btn').forEach(b => b.classList.toggle('active', b.dataset.page === pageId));
            $('mobile-drawer').classList.add('hidden');
            if (pageId === 'gallery') renderGallery(activeCat, $('search-photo').value);
            if (pageId === 'downloads') renderDownloads();
            if (pageId === 'manage') renderManage();
            if (pageId === 'leak') renderLeakOptions();
            window.scrollTo({ top: 0, behavior: force ? 'auto' : 'smooth' });
        }

        // ===== Galeri: hanya foto berstatus "tersedia" =====
        function renderGallery(cat = 'Semua', q = '') {
            const grid = $('gallery-grid');
            const query = q.toLowerCase();
            const filtered = photos.filter(p => p.status === 'tersedia' && (cat === 'Semua' || p.cat === cat) && (p.title.toLowerCase().includes(query) || p.author.toLowerCase().includes(query)));
            if (!filtered.length) {
                grid.innerHTML = '<div class="col-span-full bg-white border border-dashed border-slate-300 rounded-2xl p-8 text-center text-sm text-slate-500">Tidak ada foto yang tersedia. Foto yang sudah terjual tidak ditampilkan di katalog.</div>';
                return;
            }
            const label = role() === 'buyer' ? 'Lihat &amp; Beli' : 'Lihat Detail';
            grid.innerHTML = filtered.map(p => `
        <div data-view-id="${p.id}" class="view-card cursor-pointer bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm flex flex-col">
            <div class="relative h-44 ${p.img ? '' : 'bg-gradient-to-br ' + p.grad} flex items-center justify-center p-4" ${imgStyle(p)}>
                <div class="watermark-overlay absolute inset-0"></div>
                <span class="relative z-10 bg-slate-900/55 text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full">LumenLock Preview</span>
            </div>
            <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                <div>
                    <span class="text-[11px] font-semibold text-amber-600 uppercase">${esc(p.cat)}</span>
                    <h3 class="font-bold text-slate-900 text-sm mt-0.5">${esc(p.title)}</h3>
                    <p class="text-xs text-slate-500">Oleh ${esc(p.author)}</p>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                    <span class="font-bold text-slate-900 text-sm">${formatRp(p.price)}</span>
                    <button type="button" data-view-id="${p.id}" class="view-detail-btn px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">${label}</button>
                </div>
            </div>
        </div>`).join('');
        }

        function renderDetail() {
            const p = selectedPhoto;
            if (!p) return;
            $('detail-preview').className = `relative h-72 rounded-xl overflow-hidden flex items-center justify-center text-white font-bold text-lg select-none ${p.img ? '' : 'bg-gradient-to-br ' + p.grad}`;
            $('detail-preview').style.backgroundImage = p.img ? `url('${p.img}')` : '';
            $('detail-preview').style.backgroundSize = 'cover';
            $('detail-preview').style.backgroundPosition = 'center';
            $('detail-res').textContent = 'Resolusi Asli: ' + (p.res || '6000 × 4000 px') + ' (Terenkripsi)';
            $('detail-cat').textContent = p.cat;
            $('detail-title').textContent = p.title;
            $('detail-author').textContent = 'Fotografer: ' + p.author;
            $('detail-desc').textContent = p.desc || '';
            $('detail-sha').textContent = p.sha;
            $('detail-phash').textContent = p.phash;
            $('detail-price').textContent = formatRp(p.price);
            $('btn-buy-photo').classList.toggle('hidden', role() !== 'buyer');
        }

        