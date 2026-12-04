/* ============================================================
   SoundStage — admin interactions
   ============================================================ */
(() => {
  'use strict';

  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
  const toast = (message, type) => {
    if (window.SS?.toast) window.SS.toast(message, type);
    else console.log(message);
  };

  function initSelectAll() {
    const table = $('[data-table]');
    if (!table) return;
    const all = $('thead input[type="checkbox"]', table);
    const rows = $$('tbody input[type="checkbox"]', table);
    if (!all || !rows.length) return;
    all.addEventListener('change', () => rows.forEach((box) => { box.checked = all.checked; }));
    rows.forEach((box) => box.addEventListener('change', () => {
      const checked = rows.filter((item) => item.checked).length;
      all.checked = checked === rows.length;
      all.indeterminate = checked > 0 && checked < rows.length;
    }));
  }

  function initTableTools() {
    const table = $('[data-table]');
    if (!table) return;
    const rows = $$('tbody tr', table);
    const search = $('[data-table-search]');
    const filters = $$('[data-table-filter]');
    const count = $('[data-table-count]');
    const total = rows.length;

    function apply() {
      const q = (search?.value || '').toLowerCase().trim();
      let shown = 0;
      rows.forEach((row) => {
        let ok = true;
        if (q) ok = row.textContent.toLowerCase().includes(q);
        if (ok) {
          for (const select of filters) {
            const value = select.value;
            if (!value) continue;
            const col = Number(select.dataset.tableFilter);
            const cell = row.children[col];
            if (cell && !cell.textContent.toLowerCase().includes(value.toLowerCase())) { ok = false; break; }
          }
        }
        row.classList.toggle('is-hidden', !ok);
        if (ok) shown++;
      });
      if (count) count.textContent = `Showing ${shown} of ${total}`;
    }

    search?.addEventListener('input', apply);
    filters.forEach((select) => select.addEventListener('change', apply));
    apply();
  }

  function initRowActions() {
    $$('[data-delete]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const row = btn.closest('tr');
        const name = row?.querySelector('.cell-main strong')?.textContent || 'item';
        if (!row || !window.confirm(`Delete “${name}”? This changes this preview only; the database is unchanged.`)) return;
        row.style.opacity = '0';
        row.style.transform = 'translateX(8px)';
        window.setTimeout(() => { row.remove(); toast(`Removed ${name} from this preview only`); }, 180);
      });
    });

    $$('[data-status-action]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const row = btn.closest('tr');
        if (!row) return;
        const status = btn.dataset.statusAction;
        const badge = row.querySelector('td .badge');
        if (badge) {
          badge.textContent = status;
          badge.className = 'badge badge-' + (status === 'Approved' || status === 'Published' || status === 'Active' ? 'success' : status === 'Hidden' || status === 'Draft' ? 'neutral' : 'warning');
        }
        toast(`Preview status: ${status.toLowerCase()}; database unchanged`);
      });
    });
  }

  function initUploads() {
    $$('.dropzone input[type="file"]').forEach((input) => {
      input.addEventListener('change', () => {
        const file = input.files && input.files[0];
        const zone = input.closest('.dropzone');
        if (!file || !zone) return;
        zone.classList.add('has-file');
        let name = zone.querySelector('.dz-file');
        if (!name) {
          name = document.createElement('span');
          name.className = 'dz-file';
          zone.appendChild(name);
        }
        const size = file.size > 1048576 ? `${(file.size / 1048576).toFixed(1)} MB` : `${Math.max(1, Math.round(file.size / 1024))} KB`;
        name.textContent = `${file.name} · ${size}`;
        if (file.type.startsWith('image/')) {
          const url = URL.createObjectURL(file);
          zone.style.backgroundImage = `linear-gradient(rgba(7,6,13,.78), rgba(7,6,13,.78)), url("${url}")`;
          zone.style.backgroundSize = 'cover';
          zone.style.backgroundPosition = 'center';
        }
      });
    });
  }

  function initDemoForms() {
    $$('[data-demo-form]').forEach((form) => {
      form.addEventListener('submit', (event) => {
        event.preventDefault();
        if (!form.checkValidity()) { form.reportValidity(); return; }
        const button = event.submitter || form.querySelector('button[type="submit"]');
        const label = button?.textContent.trim() || 'Saved';
        toast(`${label} — demo only, PHP will persist this`);
      });
    });
  }

  function initCharts() {
    $$('.chart-bars .bar').forEach((bar, i) => {
      const height = bar.style.height;
      bar.style.height = '0%';
      bar.style.transition = 'height .55s cubic-bezier(.2,.7,.3,1)';
      window.setTimeout(() => { bar.style.height = height; }, 120 + i * 45);
    });
  }

  function initLiveStats() {
    const nodes = $$('[data-live-stat]');
    if (!nodes.length) return;
    fetch('../api/health.php', { headers: { Accept: 'application/json' } })
      .then((response) => response.json())
      .then((payload) => {
        if (!payload.ok) return;
        nodes.forEach((node) => {
          const value = payload.counts[node.dataset.liveStat];
          if (value !== undefined) node.textContent = Number(value).toLocaleString();
        });
      })
      .catch(() => { /* keep server-rendered fallback values */ });
  }

  function initSettingsPersist() {
    const form = $('[data-settings-form]');
    if (!form) return;
    const fields = $$('input, select, textarea', form).filter(field => field.type !== 'file');
    fields.forEach(field => { if (!field.name && field.id) field.name = field.id; });
    const saved = window.SS?.store.get('soundstage.settings', {});
    fields.forEach(field => {
      if (!saved || !Object.prototype.hasOwnProperty.call(saved, field.name)) return;
      if (field.type === 'checkbox') field.checked = saved[field.name] === true;
      else field.value = saved[field.name];
    });
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      if (!form.checkValidity()) { form.reportValidity(); return; }
      const values = {};
      fields.forEach(field => { if (field.name) values[field.name] = field.type === 'checkbox' ? field.checked : field.value; });
      try { localStorage.setItem('soundstage.settings', JSON.stringify(values)); } catch (err) { /* ignore */ }
      toast('Settings saved locally (demo)');
    });
  }

  function init() {
    initSelectAll();
    initTableTools();
    initRowActions();
    initUploads();
    initDemoForms();
    initCharts();
    initLiveStats();
    initSettingsPersist();
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
