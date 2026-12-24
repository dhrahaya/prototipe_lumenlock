document.addEventListener('submit', (e) => {
  const msg = e.target.dataset.confirm;
  if (msg && !confirm(msg)) return e.preventDefault();
  const btn = e.target.querySelector('button');
  if (btn) btn.disabled = true;
});
