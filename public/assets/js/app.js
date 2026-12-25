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
