const fail = (id, e) => { $(id).textContent = e.message; $(id).classList.remove('hidden'); };
document.addEventListener('click', (e) => {
    const am = e.target.closest('[data-auth-mode]'), lr = e.target.closest('[data-login-role]');
    if (am) authMode = am.dataset.authMode;
    if (lr) loginRole = lr.dataset.loginRole;
    if (am || lr) renderLoginTabs();
});
$('login-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    try { await api('/login', 'POST', { username: $('login-user').value.trim(), password: $('login-pass').value, role: loginRole }); location.href = '/home'; }
    catch (err) { fail('login-error', err); }
});
$('register-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!$('reg-agree').checked) return fail('reg-error', new Error('Centang persetujuan.'));
    const d = { role: loginRole, username: $('reg-user').value.trim().toLowerCase(), password: $('reg-pass').value, password_confirmation: $('reg-pass2').value };
    REG_FIELDS[loginRole].forEach(f => d[f.k] = $('reg-' + f.k).value.trim());
    try { await api('/register', 'POST', d); location.href = '/home'; } catch (err) { fail('reg-error', err); }
});
renderLoginTabs();
