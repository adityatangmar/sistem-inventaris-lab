/* Inventaris Lab — interaksi UI (vanilla JS, tanpa dependensi) */
(function () {
  'use strict';

  var body = document.body;

  /* ---- Sidebar mobile ---- */
  var toggle = document.querySelector('[data-nav-toggle]');
  var appMain = document.querySelector('.app-main');
  function setNav(open) {
    var wasOpen = body.classList.contains('nav-open');
    if (open === wasOpen) { return; }
    body.classList.toggle('nav-open', open);
    if (toggle) {
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    if (appMain) {
      if (open && window.innerWidth < 992) { appMain.setAttribute('inert', ''); }
      else { appMain.removeAttribute('inert'); }
    }
    if (open) {
      var first = document.querySelector('#sidebar .nav-item');
      if (first) { first.focus(); }
    } else if (toggle && window.innerWidth < 992) {
      toggle.focus();
    }
  }
  if (toggle) {
    toggle.addEventListener('click', function () { setNav(!body.classList.contains('nav-open')); });
  }
  document.querySelectorAll('[data-nav-close]').forEach(function (el) {
    el.addEventListener('click', function () { setNav(false); });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { setNav(false); }
  });
  window.addEventListener('resize', function () {
    if (window.innerWidth >= 992) { setNav(false); }
  });

  /* ---- Dialog konfirmasi (menggantikan window.confirm) ---- */
  var dialog = null;
  var pendingForm = null;

  function buildDialog() {
    dialog = document.createElement('dialog');
    dialog.className = 'confirm-dialog';
    dialog.setAttribute('aria-labelledby', 'confirm-title');
    dialog.innerHTML =
      '<div class="confirm-dialog__body">' +
        '<div class="confirm-dialog__icon" data-cd-icon>' +
          '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>' +
        '</div>' +
        '<h2 id="confirm-title" data-cd-title></h2>' +
        '<p data-cd-text></p>' +
      '</div>' +
      '<div class="confirm-dialog__actions">' +
        '<button type="button" class="btn btn-secondary" data-cd-cancel>Batal</button>' +
        '<button type="button" class="btn" data-cd-ok></button>' +
      '</div>';
    document.body.appendChild(dialog);

    dialog.querySelector('[data-cd-cancel]').addEventListener('click', function () { dialog.close(); });
    dialog.querySelector('[data-cd-ok]').addEventListener('click', function () {
      var form = pendingForm;
      dialog.close();
      if (form) { form.submit(); }
    });
    dialog.addEventListener('click', function (e) { if (e.target === dialog) { dialog.close(); } });
    dialog.addEventListener('close', function () { pendingForm = null; });
  }

  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm')) { return; }

    var message = form.getAttribute('data-confirm');
    e.preventDefault();

    if (typeof HTMLDialogElement !== 'function') {
      if (window.confirm(message)) { form.submit(); }
      return;
    }
    if (!dialog) { buildDialog(); }

    var tone = form.getAttribute('data-confirm-tone') || 'danger';
    var okBtn = dialog.querySelector('[data-cd-ok]');
    dialog.querySelector('[data-cd-title]').textContent = form.getAttribute('data-confirm-title') || 'Konfirmasi tindakan';
    dialog.querySelector('[data-cd-text]').textContent = message;
    dialog.querySelector('[data-cd-icon]').classList.toggle('is-ok', tone === 'ok');
    okBtn.className = 'btn ' + (tone === 'ok' ? 'btn-success' : 'btn-danger');
    okBtn.textContent = form.getAttribute('data-confirm-label') || 'Ya, lanjutkan';

    pendingForm = form;
    dialog.showModal();
    (tone === 'ok' ? okBtn : dialog.querySelector('[data-cd-cancel]')).focus();
  });

  /* ---- Status loading pada tombol submit ---- */
  document.addEventListener('submit', function (e) {
    if (e.defaultPrevented) { return; }
    var form = e.target;
    if (!(form instanceof HTMLFormElement) || form.hasAttribute('data-no-loading')) { return; }
    var btn = form.querySelector('button[type="submit"], button:not([type])');
    if (btn) { setTimeout(function () { btn.classList.add('is-loading'); }, 0); }
  });
  window.addEventListener('pageshow', function () {
    document.querySelectorAll('.btn.is-loading').forEach(function (b) { b.classList.remove('is-loading'); });
  });

  /* ---- Filter tabel pada halaman aktif ---- */
  document.querySelectorAll('[data-filter-table]').forEach(function (scope) {
    var input = scope.querySelector('[data-filter-input]');
    var seg = scope.querySelectorAll('[data-filter-status] button');
    var rows = Array.prototype.slice.call(scope.querySelectorAll('tbody tr[data-row]'));
    var emptyRow = scope.querySelector('.filter-empty');
    var counter = scope.querySelector('[data-filter-count]');
    var status = 'all';

    function apply() {
      var q = input ? input.value.trim().toLowerCase() : '';
      var shown = 0;
      rows.forEach(function (row) {
        var okText = !q || (row.getAttribute('data-search') || '').indexOf(q) !== -1;
        var okStatus = status === 'all' || row.getAttribute('data-status') === status;
        var visible = okText && okStatus;
        row.hidden = !visible;
        if (visible) { shown++; }
      });
      if (emptyRow) {
        emptyRow.classList.toggle('is-visible', shown === 0 && rows.length > 0);
        var title = emptyRow.querySelector('.empty__title');
        if (title) { title.textContent = q ? 'Tidak ada hasil untuk “' + q + '”' : 'Tidak ada hasil'; }
      }
      if (counter) { counter.textContent = shown + ' dari ' + rows.length + ' baris'; }
    }

    if (emptyRow && !emptyRow.querySelector('[data-filter-clear]')) {
      var box = emptyRow.querySelector('.empty');
      var clear = document.createElement('button');
      clear.type = 'button';
      clear.className = 'btn btn-secondary btn-sm';
      clear.setAttribute('data-filter-clear', '');
      clear.textContent = 'Hapus filter';
      clear.addEventListener('click', function () {
        if (input) { input.value = ''; input.focus(); }
        var all = scope.querySelector('[data-filter-status] [data-value="all"]');
        if (all) { all.click(); } else { apply(); }
      });
      if (box) { box.appendChild(clear); }
    }
    if (input) { input.addEventListener('input', apply); }
    seg.forEach(function (btn) {
      btn.addEventListener('click', function () {
        seg.forEach(function (b) { b.classList.remove('is-on'); b.setAttribute('aria-pressed', 'false'); });
        btn.classList.add('is-on');
        btn.setAttribute('aria-pressed', 'true');
        status = btn.getAttribute('data-value');
        apply();
      });
    });
    apply();
  });

  /* ---- Tutup notifikasi: fade + ruang menutup bersamaan ---- */
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-alert-dismiss]');
    if (!btn) { return; }
    var slot = btn.closest('[data-alert-slot]');
    if (!slot || slot.classList.contains('is-leaving')) { return; }
    slot.classList.add('is-leaving');
    var removed = false;
    function done() {
      if (removed) { return; }
      removed = true;
      slot.remove();
    }
    slot.addEventListener('transitionend', function (ev) {
      if (ev.target === slot && ev.propertyName === 'grid-template-rows') { done(); }
    });
    setTimeout(done, 320);
  });

  /* ---- Tampilkan / sembunyikan password ---- */
  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = document.getElementById(btn.getAttribute('data-toggle-password'));
      if (!input) { return; }
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
      btn.setAttribute('aria-pressed', show ? 'true' : 'false');
    });
  });

  /* ---- Tabel bertumpuk (display:block) kehilangan semantik tabel: kembalikan lewat ARIA ---- */
  document.querySelectorAll('.table-stack').forEach(function (table) {
    table.setAttribute('role', 'table');
    table.querySelectorAll('thead, tbody').forEach(function (el) { el.setAttribute('role', 'rowgroup'); });
    table.querySelectorAll('tr').forEach(function (el) { el.setAttribute('role', 'row'); });
    table.querySelectorAll('th').forEach(function (el) { el.setAttribute('role', 'columnheader'); });
    table.querySelectorAll('td').forEach(function (el) { el.setAttribute('role', 'cell'); });
  });

  /* ---- Error form: aria-invalid, aria-describedby, fokus ke field pertama yang salah ---- */
  var firstInvalid = null;
  document.querySelectorAll('.field').forEach(function (field) {
    var input = field.querySelector('input, select, textarea');
    if (!input || !input.id) { return; }
    var ids = [];
    var error = field.querySelector('.field-error');
    var hint = field.querySelector('.field-hint');
    if (error) {
      error.id = input.id + '-error';
      ids.push(error.id);
      input.setAttribute('aria-invalid', 'true');
      if (!firstInvalid) { firstInvalid = input; }
    }
    if (hint) { hint.id = hint.id || input.id + '-hint'; ids.push(hint.id); }
    if (ids.length) { input.setAttribute('aria-describedby', ids.join(' ')); }
  });
  document.querySelectorAll('.is-invalid').forEach(function (el) { el.setAttribute('aria-invalid', 'true'); });
  if (firstInvalid) { firstInvalid.focus(); }

  /* ---- Entrance dashboard diputar sekali per sesi (kelas .no-reveal diset di <head>) ---- */
  try { sessionStorage.setItem('inv-revealed', '1'); } catch (e) { /* abaikan */ }
})();
