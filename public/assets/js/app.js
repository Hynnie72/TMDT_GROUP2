// PawHome frontend helpers (dùng chung cho cả 7 thành viên)

window.pawCsrfToken = function () {
  const meta = document.querySelector('meta[name="csrf-token"]');
  return meta ? meta.getAttribute('content') : '';
};

// Toast nhỏ gọn ở góc trên bên phải
window.pawToast = function (type, message) {
  if (typeof Swal === 'undefined') {
    alert(message);
    return;
  }
  const allowed = ['success', 'error', 'warning', 'info'];
  const icon = allowed.includes(type) ? type : 'info';
  Swal.fire({
    toast: true,
    position: 'top-end',
    icon,
    title: message,
    showConfirmButton: false,
    timer: 3200,
    timerProgressBar: true,
    didOpen: (toast) => {
      toast.addEventListener('mouseenter', Swal.stopTimer);
      toast.addEventListener('mouseleave', Swal.resumeTimer);
    },
  });
};

// Hộp thoại thông báo lớn
window.pawAlert = function (type, title, text) {
  if (typeof Swal === 'undefined') {
    alert(title + (text ? '\n' + text : ''));
    return Promise.resolve();
  }
  return Swal.fire({
    icon: type || 'info',
    title,
    text: text || '',
    confirmButtonText: 'Đã hiểu',
    confirmButtonColor: '#F97316',
  });
};

// Hộp thoại xác nhận hành động (xóa, hủy đơn, tạm dừng gói...)
window.pawConfirm = function (title, text, confirmText) {
  if (typeof Swal === 'undefined') {
    return Promise.resolve(confirm(title + (text ? '\n' + text : '')));
  }
  return Swal.fire({
    icon: 'question',
    title,
    text: text || '',
    showCancelButton: true,
    confirmButtonText: confirmText || 'Đồng ý',
    cancelButtonText: 'Hủy',
    confirmButtonColor: '#F97316',
    cancelButtonColor: '#a8a29e',
    reverseButtons: true,
  }).then((res) => res.isConfirmed);
};

// Fetch API tự động gắn CSRF header + Accept JSON
window.pawFetch = async function (url, options = {}) {
  const headers = Object.assign(
    {
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': window.pawCsrfToken(),
    },
    options.headers || {}
  );
  if (options.body && typeof options.body === 'object' && !(options.body instanceof FormData)) {
    headers['Content-Type'] = 'application/json';
    options.body = JSON.stringify(options.body);
  }
  const response = await fetch(url, Object.assign({}, options, { headers }));
  const contentType = response.headers.get('content-type') || '';
  const data = contentType.includes('application/json') ? await response.json() : await response.text();
  if (!response.ok) {
    const errMsg = (data && data.message) ? data.message : 'Có lỗi xảy ra, vui lòng thử lại.';
    throw new Error(errMsg);
  }
  return data;
};

// Thanh điều hướng nổi "ĐI TỚI MỤC" (Scroll Spy + Hover/Tap + Hash URL mượt)
window.pawSectionNav = function (items) {
  return {
    items: Array.isArray(items) ? items : [],
    activeId: (Array.isArray(items) && items[0]) ? items[0].id : '',
    hoverOpen: false,
    pinnedOpen: false,
    get isOpen() {
      return this.hoverOpen || this.pinnedOpen;
    },
    init() {
      if (!this.items.length) return;
      const hash = window.location.hash ? window.location.hash.slice(1) : '';
      if (hash && this.items.some((it) => it.id === hash)) {
        this.activeId = hash;
      }

      const updateActive = () => {
        const nearBottom = (window.innerHeight + window.scrollY) >= (document.documentElement.scrollHeight - 80);
        if (nearBottom) {
          this.activeId = this.items[this.items.length - 1].id;
          return;
        }
        const offset = 150;
        let current = this.items[0].id;
        for (const it of this.items) {
          const el = document.getElementById(it.id);
          if (!el) continue;
          const top = el.getBoundingClientRect().top;
          if (top <= offset) {
            current = it.id;
          }
        }
        this.activeId = current;
      };

      updateActive();
      let ticking = false;
      window.addEventListener('scroll', () => {
        if (ticking) return;
        ticking = true;
        window.requestAnimationFrame(() => {
          updateActive();
          ticking = false;
        });
      }, { passive: true });
      window.addEventListener('hashchange', () => {
        const h = window.location.hash ? window.location.hash.slice(1) : '';
        if (h && this.items.some((it) => it.id === h)) {
          this.activeId = h;
        }
      });
    },
    togglePin() {
      this.pinnedOpen = !this.pinnedOpen;
    },
    close() {
      this.hoverOpen = false;
      this.pinnedOpen = false;
    },
    jumpTo(id) {
      const el = document.getElementById(id);
      if (!el) return;
      this.activeId = id;
      el.scrollIntoView({ behavior: 'smooth', block: 'start' });
      if (window.history && window.history.replaceState) {
        window.history.replaceState(null, '', '#' + id);
      }
      this.pinnedOpen = false;
    },
  };
};
