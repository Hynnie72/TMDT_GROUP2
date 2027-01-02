/* PawHome TV2 — gợi ý & lịch sử tìm kiếm (lưu cục bộ, không cần đăng nhập). */
(() => {
  'use strict';
  const script = document.currentScript;
  const suggestUrl = script?.dataset.suggestUrl;
  if (!suggestUrl) return;
  const key = 'pawhome_tv2_recent_searches_v1';
  const readHistory = () => {
    try {
      const value = JSON.parse(localStorage.getItem(key) || '[]');
      return Array.isArray(value) ? value.filter(x => typeof x === 'string').slice(0, 6) : [];
    } catch { return []; }
  };
  const saveSearch = (term) => {
    const value = term.trim().slice(0, 100);
    if (!value) return;
    try {
      localStorage.setItem(key, JSON.stringify([value, ...readHistory().filter(s => s.toLowerCase() !== value.toLowerCase())].slice(0, 6)));
    } catch { /* localStorage có thể bị chặn */ }
  };
  const inputs = document.querySelectorAll('form[action] input[name="q"]');
  inputs.forEach(input => {
    const form = input.closest('form');
    if (!form) return;
    const box = document.createElement('div');
    box.className = 'hidden absolute z-50 top-full left-0 right-0 mt-2 bg-white rounded-xl border border-orange-200 shadow-xl max-h-72 overflow-y-auto text-sm';
    box.setAttribute('role', 'listbox');
    const holder = input.parentElement;
    if (!holder) return;
    holder.style.position = 'relative';
    holder.appendChild(box);
    let request = null;
    let timer = null;
    let version = 0;
    const hide = () => { box.classList.add('hidden'); box.replaceChildren(); };
    const show = (items, history = false) => {
      box.replaceChildren();
      if (!items.length) return hide();
      if (history) {
        const heading = document.createElement('div');
        heading.textContent = 'Tìm kiếm gần đây';
        heading.className = 'px-3 pt-3 pb-1 text-xs font-bold text-stone-500';
        box.appendChild(heading);
      }
      items.forEach(item => {
        const term = history ? item : item.name;
        const link = document.createElement('a');
        link.href = new URL(form.action, location.href).toString() + '?q=' + encodeURIComponent(term);
        link.textContent = term;
        link.className = 'block px-3 py-2 hover:bg-orange-50 focus:bg-orange-50 focus:outline-none text-stone-800';
        link.setAttribute('role', 'option');
        link.addEventListener('click', () => saveSearch(term));
        box.appendChild(link);
      });
      if (history) {
        const clear = document.createElement('button');
        clear.type = 'button';
        clear.textContent = 'Xóa lịch sử tìm kiếm';
        clear.className = 'px-3 py-2 text-xs text-orange-600 hover:underline';
        clear.addEventListener('click', () => { localStorage.removeItem(key); hide(); });
        box.appendChild(clear);
      }
      box.classList.remove('hidden');
    };
    const update = () => {
      const term = input.value.trim();
      if (request) request.abort();
      clearTimeout(timer);
      const token = ++version;
      if (term.length < 2) { show(readHistory(), true); return; }
      timer = setTimeout(async () => {
        request = new AbortController();
        try {
          const res = await fetch(suggestUrl + '?q=' + encodeURIComponent(term), { signal: request.signal, headers: { Accept: 'application/json' } });
          if (!res.ok) return hide();
          const data = await res.json();
          if (token === version && document.activeElement === input) show(Array.isArray(data.items) ? data.items : []);
        } catch (e) { if (e.name !== 'AbortError') hide(); }
      }, 220);
    };
    input.setAttribute('autocomplete', 'off');
    input.addEventListener('focus', update);
    input.addEventListener('input', update);
    input.addEventListener('keydown', e => { if (e.key === 'Escape') hide(); });
    form.addEventListener('submit', () => saveSearch(input.value));
    document.addEventListener('pointerdown', e => { if (!holder.contains(e.target)) hide(); });
  });
})();
