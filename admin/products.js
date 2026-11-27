// Admin — Products CRUD (demo: data lives in this browser via Catalog/localStorage)
(function () {
  const $ = s => document.querySelector(s);
  const esc = Catalog.escape;
  const CATS = Catalog.CATEGORIES;

  let products = Catalog.all();
  const ui = { q: '', cat: 'all', status: 'all' };
  let pendingImg = null;   // image for the product being edited (data URL or URL)
  let deleteId = null;
  let lastFocus = null;

  // ---------- Session ----------
  const session = Admin.session();
  $('#who').textContent = session ? session.email : '';
  $('#logout').addEventListener('click', () => Admin.logout());

  // ---------- Sidebar (mobile) ----------
  const sidebar = $('#sidebar'), sOverlay = $('#sidebar-overlay');
  const setSidebar = open => { sidebar.classList.toggle('open', open); sOverlay.classList.toggle('open', open); };
  $('#sidebar-open').addEventListener('click', () => setSidebar(true));
  $('#sidebar-close').addEventListener('click', () => setSidebar(false));
  sOverlay.addEventListener('click', () => setSidebar(false));

  // ---------- Toast ----------
  let toastTimer;
  function toast(msg, kind = 'ok') {
    $('#toast-text').textContent = msg;
    $('#toast-dot').style.background = kind === 'error' ? 'var(--danger)' : kind === 'ok' ? 'var(--ok)' : 'var(--molten)';
    $('#toast').classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => $('#toast').classList.remove('show'), 2800);
  }

  function persist(next, okMsg) {
    if (!Catalog.save(next)) {
      toast('Storage full — use a smaller image or an image URL.', 'error');
      return false;
    }
    products = next;
    render();
    okMsg && toast(okMsg);
    return true;
  }

  // ---------- Filters ----------
  $('#cat-chips').innerHTML = [['all', 'All'], ...Object.entries(CATS).map(([k, v]) => [k, v.split(' ')[0]])]
    .map(([k, v]) => `<button class="chip" data-cat="${k}" aria-pressed="${k === 'all'}">${v}</button>`).join('');
  $('#cat-chips').addEventListener('click', e => {
    const b = e.target.closest('[data-cat]');
    if (!b) return;
    ui.cat = b.dataset.cat;
    document.querySelectorAll('#cat-chips .chip').forEach(c => c.setAttribute('aria-pressed', c === b));
    render();
  });
  $('#search').addEventListener('input', e => { ui.q = e.target.value.trim().toLowerCase(); render(); });
  $('#status-filter').addEventListener('change', e => { ui.status = e.target.value; render(); });

  // ---------- Render ----------
  function stats() {
    const pub = products.filter(p => p.status === 'published').length;
    $('#s-total').textContent = products.length;
    $('#s-pub').textContent = pub;
    $('#s-draft').textContent = products.length - pub;
    $('#nav-count').textContent = products.length;
    const temps = products.map(p => parseInt(String(p.spec).match(/(\d{3,4})\s*°C/)?.[1])).filter(Boolean);
    $('#s-peak').textContent = temps.length ? Math.max(...temps) + '°C' : '—';
  }

  function thumb(p) {
    const src = Catalog.imgSrc(p, '../');
    return `<div class="w-14 h-14 shrink-0 overflow-hidden grid place-items-center font-display font-extrabold text-lg" style="background:var(--panel-2)">
      ${src ? `<img src="${esc(src)}" alt="" class="w-full h-full object-cover" loading="lazy" onerror="this.replaceWith(document.createTextNode('${esc(p.name.slice(0, 2).toUpperCase())}'))" />` : esc(p.name.slice(0, 2).toUpperCase())}
    </div>`;
  }

  function render() {
    stats();
    const list = products.filter(p =>
      (ui.cat === 'all' || p.cat === ui.cat) &&
      (ui.status === 'all' || p.status === ui.status) &&
      (!ui.q || [p.name, p.spec, p.desc, p.uses].join(' ').toLowerCase().includes(ui.q))
    );

    $('#rows').innerHTML = list.map(p => `
      <div class="row grid grid-cols-[1fr_auto] md:grid-cols-[minmax(0,1fr)_170px_150px_130px_110px] gap-x-4 gap-y-3 items-center px-5 py-4 border-b line">
        <div class="flex items-center gap-4 min-w-0">
          ${thumb(p)}
          <div class="min-w-0">
            <p class="font-display font-bold uppercase text-xl leading-tight truncate">${esc(p.name)}</p>
            <p class="text-sm muted truncate">${p.spec ? `<span class="${p.hot ? 'text-molten-500 font-semibold' : ''}">${esc(p.spec)}</span> · ` : ''}${esc(p.uses || p.desc)}</p>
          </div>
        </div>
        <span class="hidden md:block text-sm font-semibold">${esc(CATS[p.cat] || p.cat)}</span>
        <span class="hidden md:block font-mono text-sm">${p.price ? 'KES ' + Number(p.price).toLocaleString() : '<span class="muted">On request</span>'}</span>
        <span class="hidden md:block"><button class="pill ${p.status}" data-toggle="${p.id}" title="Click to ${p.status === 'published' ? 'unpublish' : 'publish'}">${p.status}</button></span>
        <div class="flex items-center justify-end gap-2">
          <button class="pill ${p.status} md:hidden" data-toggle="${p.id}">${p.status === 'published' ? 'Live' : 'Draft'}</button>
          <button class="icon-btn !w-9 !h-9" data-edit="${p.id}" aria-label="Edit ${esc(p.name)}" title="Edit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16z"/></svg>
          </button>
          <button class="icon-btn !w-9 !h-9 hover:!text-red-500 hover:!border-red-500" data-delete="${p.id}" aria-label="Delete ${esc(p.name)}" title="Delete">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
          </button>
        </div>
      </div>`).join('');

    const empty = !list.length;
    $('#empty').classList.toggle('hidden', !empty);
    $('#empty-hint').textContent = products.length ? 'No products match your filters.' : 'Click “Add product” to get started.';
    $('#showing').textContent = `Showing ${list.length} of ${products.length}`;
  }

  $('#rows').addEventListener('click', e => {
    const t = e.target.closest('[data-edit],[data-delete],[data-toggle]');
    if (!t) return;
    if (t.dataset.edit) openDrawer(products.find(p => p.id === t.dataset.edit));
    if (t.dataset.delete) askDelete(t.dataset.delete);
    if (t.dataset.toggle) {
      const next = products.map(p => p.id === t.dataset.toggle
        ? { ...p, status: p.status === 'published' ? 'draft' : 'published', updatedAt: Date.now() } : p);
      const p = next.find(x => x.id === t.dataset.toggle);
      persist(next, p.status === 'published' ? `“${p.name}” is live on the site` : `“${p.name}” moved to drafts`);
    }
  });

  // ---------- Drawer / form ----------
  const form = $('#product-form');
  form.cat.innerHTML = Object.entries(CATS).map(([k, v]) => `<option value="${k}">${v}</option>`).join('');

  function setPreview(src) {
    pendingImg = src || null;
    const img = $('#img-preview');
    img.classList.toggle('hidden', !src);
    $('#drop-hint').classList.toggle('hidden', !!src);
    if (src) img.src = src; else img.removeAttribute('src');
  }

  function openDrawer(p) {
    lastFocus = document.activeElement;
    form.reset();
    $('#form-error').classList.add('hidden');
    const editing = !!p;
    $('#drawer-title').textContent = editing ? 'Edit product' : 'Add product';
    $('#drawer-kicker').textContent = editing ? `ID ${p.id}` : 'New entry';
    $('#save-btn').textContent = editing ? 'Save changes' : 'Add product';
    form.id.value = p?.id || '';
    form.name.value = p?.name || '';
    form.cat.value = p?.cat || (ui.cat !== 'all' ? ui.cat : 'thermal');
    form.spec.value = p?.spec || '';
    form.desc.value = p?.desc || '';
    form.uses.value = p?.uses || '';
    form.price.value = p?.price || '';
    form.status.value = p?.status || 'published';
    form.hot.checked = !!p?.hot;
    form.imgUrl.value = p?.img && /^https?:/.test(p.img) ? p.img : '';
    setPreview(p ? Catalog.imgSrc(p, '../') : '');
    pendingImg = p?.img || null; // keep stored (unprefixed) path
    $('#drawer').classList.add('open');
    $('#drawer-overlay').classList.add('open');
    setTimeout(() => form.name.focus(), 50);
  }
  function closeDrawer() {
    $('#drawer').classList.remove('open');
    $('#drawer-overlay').classList.remove('open');
    lastFocus && lastFocus.focus();
  }
  $('#add-btn').addEventListener('click', () => openDrawer(null));
  document.querySelectorAll('[data-close-drawer]').forEach(b => b.addEventListener('click', closeDrawer));
  $('#drawer-overlay').addEventListener('click', closeDrawer);

  // Image: upload, drop, URL
  const dz = $('#dropzone'), file = $('#img-file');
  dz.addEventListener('click', () => file.click());
  dz.addEventListener('dragover', e => { e.preventDefault(); dz.classList.add('drag'); });
  dz.addEventListener('dragleave', () => dz.classList.remove('drag'));
  dz.addEventListener('drop', e => {
    e.preventDefault(); dz.classList.remove('drag');
    const f = e.dataTransfer.files[0];
    if (f) loadFile(f);
  });
  file.addEventListener('change', () => { if (file.files[0]) loadFile(file.files[0]); file.value = ''; });
  form.imgUrl.addEventListener('change', () => {
    const v = form.imgUrl.value.trim();
    if (v) setPreview(v);
  });
  $('#img-clear').addEventListener('click', () => { form.imgUrl.value = ''; setPreview(''); });

  // Downscale + compress so uploads fit in browser storage
  function loadFile(f) {
    if (!f.type.startsWith('image/')) return toast('That file is not an image.', 'error');
    const reader = new FileReader();
    reader.onload = () => {
      const img = new Image();
      img.onload = () => {
        const max = 1200;
        const scale = Math.min(1, max / Math.max(img.width, img.height));
        const c = document.createElement('canvas');
        c.width = Math.round(img.width * scale);
        c.height = Math.round(img.height * scale);
        c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
        form.imgUrl.value = '';
        setPreview(c.toDataURL('image/jpeg', 0.8));
        toast('Image ready', 'info');
      };
      img.onerror = () => toast('Could not read that image.', 'error');
      img.src = reader.result;
    };
    reader.readAsDataURL(f);
  }

  form.addEventListener('submit', e => {
    e.preventDefault();
    const err = $('#form-error');
    const missing = ['name', 'cat', 'desc'].find(k => !form[k].value.trim());
    if (missing) {
      err.textContent = 'Please fill in the required fields (marked *).';
      err.classList.remove('hidden');
      form[missing].focus();
      return;
    }
    const url = form.imgUrl.value.trim();
    const data = {
      name: form.name.value.trim(),
      cat: form.cat.value,
      spec: form.spec.value.trim(),
      desc: form.desc.value.trim(),
      uses: form.uses.value.trim(),
      price: form.price.value.trim(),
      status: form.status.value,
      hot: form.hot.checked,
      img: url || pendingImg || '',
      updatedAt: Date.now()
    };
    const id = form.id.value;
    const next = id
      ? products.map(p => p.id === id ? { ...p, ...data } : p)
      : [{ id: Catalog.newId(), ...data }, ...products];
    if (persist(next, id ? `“${data.name}” updated` : `“${data.name}” added${data.status === 'published' ? ' and live' : ' as draft'}`)) closeDrawer();
  });

  // ---------- Delete ----------
  function askDelete(id) {
    lastFocus = document.activeElement;
    deleteId = id;
    const p = products.find(x => x.id === id);
    $('#confirm-text').textContent = `“${p.name}” will be removed from the catalogue and the public site.`;
    $('#confirm').classList.add('open');
    $('#modal-overlay').classList.add('open');
    $('#confirm-yes').focus();
  }
  function closeModal() {
    $('#confirm').classList.remove('open');
    $('#modal-overlay').classList.remove('open');
    deleteId = null;
    lastFocus && lastFocus.focus();
  }
  document.querySelectorAll('[data-close-modal]').forEach(b => b.addEventListener('click', closeModal));
  $('#modal-overlay').addEventListener('click', closeModal);
  $('#confirm-yes').addEventListener('click', () => {
    const p = products.find(x => x.id === deleteId);
    persist(products.filter(x => x.id !== deleteId), `“${p.name}” deleted`);
    closeModal();
  });

  // Restore the default catalogue (handy when demoing)
  $('#reset-btn').addEventListener('click', () => {
    products = Catalog.reset();
    render();
    toast('Demo catalogue restored', 'info');
  });

  document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    if ($('#confirm').classList.contains('open')) closeModal();
    else if ($('#drawer').classList.contains('open')) closeDrawer();
    else setSidebar(false);
  });

  // Sync if the catalogue changes in another tab
  window.addEventListener('storage', e => {
    if (e.key === Catalog.KEY || e.key === null) { products = Catalog.all(); render(); }
  });

  render();
})();
