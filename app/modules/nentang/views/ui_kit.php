<section class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-10 space-y-10">
  <!-- Header giới thiệu -->
  <div class="rounded-3xl bg-white border border-orange-100 p-6 sm:p-8 shadow-sm paw-pattern">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <span class="inline-block px-3 py-1 rounded-full bg-paw-orange-soft text-paw-orange text-xs font-bold mb-2">UI Kit · Dành cho cả nhóm copy dùng chung</span>
        <h1 class="font-display font-black text-2xl sm:text-3xl text-paw-ink">Mẫu giao diện PawHome</h1>
        <p class="text-sm text-paw-muted mt-1">
          Kiểm tra độ hiển thị trên điện thoại (2 cột), máy tính bảng (3 cột) và laptop (4 cột).
        </p>
      </div>
      <div class="flex flex-wrap gap-2">
        <a href="<?= e(url('/mau-giao-dien/admin')) ?>" class="px-4 py-2 rounded-full bg-paw-mint-soft text-paw-mint-dark hover:bg-teal-100 text-xs font-bold transition">
          Xem khung nhân viên / admin →
        </a>
      </div>
    </div>
  </div>

  <!-- 1. Bảng màu & Typography -->
  <div id="bang-mau" class="scroll-mt-28 space-y-4">
    <h2 class="font-display font-extrabold text-xl">1. Bảng màu &amp; phông chữ</h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
      <div class="rounded-2xl bg-white border border-orange-100 p-3">
        <div class="h-14 rounded-xl bg-[#F97316] mb-2"></div>
        <p class="text-xs font-bold">Cam mơ (Primary)</p>
        <p class="text-[11px] text-paw-muted"><code>bg-paw-orange</code> · #F97316</p>
      </div>
      <div class="rounded-2xl bg-white border border-orange-100 p-3">
        <div class="h-14 rounded-xl bg-[#14B8A6] mb-2"></div>
        <p class="text-xs font-bold">Xanh mint (Secondary)</p>
        <p class="text-[11px] text-paw-muted"><code>bg-paw-mint</code> · #14B8A6</p>
      </div>
      <div class="rounded-2xl bg-white border border-orange-100 p-3">
        <div class="h-14 rounded-xl bg-[#FFFBF5] border border-orange-100 mb-2"></div>
        <p class="text-xs font-bold">Kem sữa (Nền)</p>
        <p class="text-[11px] text-paw-muted"><code>bg-paw-cream</code> · #FFFBF5</p>
      </div>
      <div class="rounded-2xl bg-white border border-orange-100 p-3">
        <div class="h-14 rounded-xl bg-[#292524] mb-2"></div>
        <p class="text-xs font-bold">Nâu đen (Chữ)</p>
        <p class="text-[11px] text-paw-muted"><code>text-paw-ink</code> · #292524</p>
      </div>
      <div class="rounded-2xl bg-white border border-orange-100 p-3">
        <div class="h-14 rounded-xl bg-[#57534E] mb-2"></div>
        <p class="text-xs font-bold">Xám ấm (Chữ phụ)</p>
        <p class="text-[11px] text-paw-muted"><code>text-paw-muted</code> · #57534E</p>
      </div>
    </div>
  </div>

  <!-- 2. Nút bấm & Nhãn (Badges) -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div id="nut-bam" class="scroll-mt-28 rounded-3xl bg-white border border-orange-100 p-6 shadow-sm space-y-4">
      <h2 class="font-display font-extrabold text-xl">2. Nút bấm mẫu</h2>
      <div class="flex flex-wrap items-center gap-3">
        <button type="button" class="px-6 py-2.5 rounded-full bg-paw-orange hover:bg-paw-orange-dark text-white text-sm font-semibold shadow-sm transition">
          Thêm vào giỏ
        </button>
        <button type="button" class="px-6 py-2.5 rounded-full bg-paw-mint hover:bg-paw-mint-dark text-white text-sm font-semibold shadow-sm transition">
          Đăng ký định kỳ
        </button>
        <button type="button" class="px-5 py-2.5 rounded-full bg-paw-orange-soft hover:bg-orange-100 text-paw-orange text-sm font-semibold transition">
          Mua lại
        </button>
        <button type="button" class="px-5 py-2.5 rounded-full bg-white border border-orange-200 hover:bg-paw-cream text-paw-ink text-sm font-semibold transition">
          Xem chi tiết
        </button>
        <button type="button" class="px-5 py-2.5 rounded-full bg-red-500 hover:bg-red-600 text-white text-sm font-semibold transition">
          Hủy đơn
        </button>
        <button type="button" disabled class="px-5 py-2.5 rounded-full bg-stone-200 text-stone-400 text-sm font-semibold cursor-not-allowed">
          Hết hàng
        </button>
      </div>

      <div class="pt-3 border-t border-orange-50">
        <p class="text-xs font-bold uppercase tracking-wide text-stone-400 mb-3">Thử thông báo SweetAlert2</p>
        <div class="flex flex-wrap gap-2">
          <button type="button" onclick="pawToast('success', 'Đã thêm vào giỏ hàng!')" class="px-4 py-2 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold hover:bg-emerald-100 transition">Toast thành công</button>
          <button type="button" onclick="pawToast('error', 'Mã giảm giá đã hết hạn sử dụng.')" class="px-4 py-2 rounded-full bg-red-50 text-red-700 border border-red-200 text-xs font-semibold hover:bg-red-100 transition">Toast lỗi</button>
          <button type="button" onclick="pawAlert('info', 'Chính sách freeship', 'Miễn phí giao nội thành TP.HCM cho đơn từ 400.000₫!')" class="px-4 py-2 rounded-full bg-sky-50 text-sky-700 border border-sky-200 text-xs font-semibold hover:bg-sky-100 transition">Alert hộp thoại</button>
          <button type="button" onclick="pawConfirm('Xác nhận hủy đơn?', 'Hàng sẽ được hoàn lại vào kho.', 'Hủy đơn').then(ok => ok && pawToast('success', 'Đã bấm đồng ý!'))" class="px-4 py-2 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-xs font-semibold hover:bg-amber-100 transition">Confirm xác nhận</button>
        </div>
      </div>
    </div>

    <div id="nhan-trang-thai" class="scroll-mt-28 rounded-3xl bg-white border border-orange-100 p-6 shadow-sm space-y-4">
      <h2 class="font-display font-extrabold text-xl">3. Nhãn trạng thái &amp; thẻ bộ lọc</h2>
      <div class="flex flex-wrap gap-2">
        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">Còn hàng</span>
        <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">Sắp hết hàng</span>
        <span class="px-3 py-1 rounded-full bg-red-50 text-red-600 text-xs font-semibold">Hết hàng</span>
        <span class="px-3 py-1 rounded-full bg-paw-mint-soft text-paw-mint-dark text-xs font-semibold">Phù hợp bé Miu</span>
        <span class="px-3 py-1 rounded-full bg-stone-100 text-stone-500 text-xs font-semibold">Chưa phù hợp</span>
        <span class="px-3 py-1 rounded-full bg-paw-orange text-white text-xs font-bold">-15%</span>
        <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">Có thể đổi trả</span>
        <span class="px-3 py-1 rounded-full bg-rose-50 text-rose-600 text-xs font-semibold">Không đổi trả</span>
      </div>

      <div class="pt-3 border-t border-orange-50">
        <p class="text-xs font-bold uppercase tracking-wide text-stone-400 mb-2">Thẻ bộ lọc đang chọn</p>
        <div class="flex flex-wrap items-center gap-2">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-paw-orange-soft border border-orange-200 text-paw-orange text-xs font-semibold">
            Mèo <button type="button" class="hover:text-paw-ink">×</button>
          </span>
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-paw-orange-soft border border-orange-200 text-paw-orange text-xs font-semibold">
            Dưới 200.000₫ <button type="button" class="hover:text-paw-ink">×</button>
          </span>
          <button type="button" class="text-xs font-medium text-paw-muted hover:text-paw-orange underline ml-1">Xóa tất cả</button>
        </div>
      </div>
    </div>
  </div>

  <!-- 3. Form mẫu -->
  <div id="form-mau" class="scroll-mt-28 rounded-3xl bg-white border border-orange-100 p-6 sm:p-8 shadow-sm">
    <h2 class="font-display font-extrabold text-xl mb-1">4. Form mẫu (có CSRF &amp; trạng thái lỗi)</h2>
    <p class="text-xs text-paw-muted mb-5">Mọi form POST đều chèn <code>&lt;?= csrf_field() ?&gt;</code> và nút bấm đủ lớn để dễ chạm trên điện thoại.</p>

    <form onsubmit="event.preventDefault(); pawToast('info', 'Đây là form mẫu, chưa gửi dữ liệu.');" class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <?= csrf_field() ?>
      <div>
        <label class="block text-sm font-semibold mb-1.5">Họ và tên <span class="text-red-500">*</span></label>
        <input
          type="text"
          placeholder="Ví dụ: Nguyễn Minh Anh"
          class="w-full h-11 px-4 rounded-2xl bg-paw-cream border border-orange-200 text-sm focus:outline-none focus:ring-2 focus:ring-paw-orange/40 focus:border-paw-orange transition"
        >
      </div>

      <div>
        <label class="block text-sm font-semibold mb-1.5">Số điện thoại (trạng thái lỗi)</label>
        <input
          type="tel"
          value="09012"
          class="w-full h-11 px-4 rounded-2xl bg-red-50/40 border border-red-300 text-sm focus:outline-none focus:ring-2 focus:ring-red-200"
        >
        <p class="text-xs text-red-600 mt-1">Số điện thoại cần đủ 10 chữ số.</p>
      </div>

      <div>
        <label class="block text-sm font-semibold mb-1.5">Loài thú cưng</label>
        <select class="w-full h-11 px-4 rounded-2xl bg-paw-cream border border-orange-200 text-sm focus:outline-none focus:ring-2 focus:ring-paw-orange/40 focus:border-paw-orange">
          <option>Mèo</option>
          <option>Chó</option>
          <option>Dùng chung chó &amp; mèo</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-semibold mb-1.5">Chọn cỡ mẫu</label>
        <div class="flex flex-wrap gap-2">
          <label class="cursor-pointer">
            <input type="radio" name="size" class="peer sr-only" checked>
            <span class="inline-flex h-11 px-5 items-center rounded-2xl border border-orange-200 bg-white text-sm font-semibold peer-checked:bg-paw-orange peer-checked:text-white peer-checked:border-paw-orange transition">Cỡ S</span>
          </label>
          <label class="cursor-pointer">
            <input type="radio" name="size" class="peer sr-only">
            <span class="inline-flex h-11 px-5 items-center rounded-2xl border border-orange-200 bg-white text-sm font-semibold peer-checked:bg-paw-orange peer-checked:text-white peer-checked:border-paw-orange transition">Cỡ M</span>
          </label>
          <label class="cursor-pointer">
            <input type="radio" name="size" class="peer sr-only">
            <span class="inline-flex h-11 px-5 items-center rounded-2xl border border-orange-200 bg-white text-sm font-semibold peer-checked:bg-paw-orange peer-checked:text-white peer-checked:border-paw-orange transition">Cỡ L</span>
          </label>
        </div>
      </div>

      <div class="md:col-span-2">
        <label class="block text-sm font-semibold mb-1.5">Ghi chú cho đơn hàng</label>
        <textarea
          rows="3"
          placeholder="Giao giờ hành chính, gọi trước khi đến..."
          class="w-full p-4 rounded-2xl bg-paw-cream border border-orange-200 text-sm focus:outline-none focus:ring-2 focus:ring-paw-orange/40 focus:border-paw-orange transition"
        ></textarea>
      </div>

      <div class="md:col-span-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-1">
        <label class="inline-flex items-center gap-2.5 text-sm text-paw-muted cursor-pointer">
          <input type="checkbox" checked class="w-4 h-4 accent-orange-500 rounded">
          <span>Tôi đồng ý với điều khoản sử dụng và chính sách bảo mật dữ liệu.</span>
        </label>
        <button type="submit" class="px-7 py-3 rounded-full bg-paw-orange hover:bg-paw-orange-dark text-white text-sm font-semibold shadow-sm transition">
          Gửi thông tin mẫu
        </button>
      </div>
    </form>
  </div>

  <!-- 4. Lưới thẻ sản phẩm mẫu: 2 cột mobile, 3 cột tablet, 4 cột laptop -->
  <div id="luoi-san-pham" class="scroll-mt-28 space-y-4">
    <div class="flex items-end justify-between gap-3">
      <div>
        <h2 class="font-display font-extrabold text-xl">5. Lưới thẻ sản phẩm mẫu (2 / 3 / 4 cột)</h2>
        <p class="text-xs text-paw-muted">Thu nhỏ trình duyệt để kiểm tra bố cục tự co giãn.</p>
      </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-5">
      <?php
      $samples = [
        ['name' => 'Cát đậu nành Tofu hương trà xanh 6L', 'price' => 119000, 'old' => 140000, 'tag' => '-15%', 'fit' => 'Phù hợp bé Miu', 'stock' => 'Còn hàng', 'stockClass' => 'bg-emerald-50 text-emerald-700', 'return' => 'Không đổi trả'],
        ['name' => 'Ổ nằm bông tròn mềm mịn cho chó mèo', 'price' => 269000, 'old' => 0, 'tag' => '', 'fit' => 'Phù hợp bé Miu', 'stock' => 'Sắp hết hàng', 'stockClass' => 'bg-amber-50 text-amber-700', 'return' => 'Có thể đổi trả'],
        ['name' => 'Vòng cổ kèm chuông họa tiết hoa cúc', 'price' => 49000, 'old' => 65000, 'tag' => '-25%', 'fit' => 'Gói giao định kỳ', 'stock' => 'Còn hàng', 'stockClass' => 'bg-emerald-50 text-emerald-700', 'return' => 'Có thể đổi trả'],
        ['name' => 'Bát ăn nghiêng chống gù kèm đế gỗ', 'price' => 185000, 'old' => 0, 'tag' => '', 'fit' => '', 'stock' => 'Hết hàng', 'stockClass' => 'bg-red-50 text-red-600', 'return' => 'Có thể đổi trả'],
      ];
      foreach ($samples as $p):
        $out = $p['stock'] === 'Hết hàng';
      ?>
        <article class="group bg-white rounded-3xl border border-orange-100 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
          <div class="relative aspect-square bg-paw-orange-soft/70 flex items-center justify-center p-6">
            <img src="<?= e(asset('images/logo-icon.svg')) ?>" alt="Ảnh sản phẩm mẫu" class="w-16 h-16 opacity-60 group-hover:scale-105 transition">
            <?php if ($p['tag']): ?>
              <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full bg-paw-orange text-white text-[11px] font-bold"><?= e($p['tag']) ?></span>
            <?php endif ?>
            <span class="absolute top-3 right-3 px-2 py-0.5 rounded-full text-[10px] font-semibold <?= $p['stockClass'] ?>"><?= e($p['stock']) ?></span>
          </div>
          <div class="p-3.5 sm:p-4 flex flex-col flex-1">
            <div class="flex flex-wrap gap-1 mb-1.5 min-h-[20px]">
              <?php if ($p['fit']): ?>
                <span class="px-2 py-0.5 rounded-full bg-paw-mint-soft text-paw-mint-dark text-[10px] font-semibold"><?= e($p['fit']) ?></span>
              <?php endif ?>
              <span class="px-2 py-0.5 rounded-full bg-stone-100 text-stone-500 text-[10px]"><?= e($p['return']) ?></span>
            </div>
            <h3 class="text-sm font-semibold text-paw-ink line-clamp-2 leading-snug mb-2"><?= e($p['name']) ?></h3>
            <div class="mt-auto">
              <div class="flex items-baseline gap-2 mb-3">
                <span class="font-display font-extrabold text-base text-paw-orange"><?= e(format_money($p['price'])) ?></span>
                <?php if ($p['old'] > 0): ?>
                  <span class="text-xs text-stone-400 line-through"><?= e(format_money($p['old'])) ?></span>
                <?php endif ?>
              </div>
              <button
                type="button"
                <?= $out ? 'disabled' : 'onclick="pawToast(\'success\', \'Đã thêm vào giỏ (mẫu)!\')"' ?>
                class="w-full h-10 rounded-full text-xs sm:text-sm font-semibold transition <?= $out ? 'bg-stone-200 text-stone-400 cursor-not-allowed' : 'bg-paw-orange hover:bg-paw-orange-dark text-white' ?>"
              >
                <?= $out ? 'Báo khi có hàng' : 'Thêm vào giỏ' ?>
              </button>
            </div>
          </div>
        </article>
      <?php endforeach ?>
    </div>
  </div>

  <!-- 5. Skeleton loading & Trạng thái trống -->
  <div id="skeleton" class="scroll-mt-28 grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="rounded-3xl bg-white border border-orange-100 p-6 shadow-sm space-y-4">
      <h2 class="font-display font-extrabold text-xl">6. Khung chờ mờ (Skeleton loading)</h2>
      <div class="grid grid-cols-2 gap-3">
        <div class="rounded-2xl border border-stone-100 p-3 space-y-2.5">
          <div class="aspect-square rounded-xl skeleton"></div>
          <div class="h-3 rounded-full skeleton w-4/5"></div>
          <div class="h-3 rounded-full skeleton w-1/2"></div>
          <div class="h-8 rounded-full skeleton"></div>
        </div>
        <div class="rounded-2xl border border-stone-100 p-3 space-y-2.5">
          <div class="aspect-square rounded-xl skeleton"></div>
          <div class="h-3 rounded-full skeleton w-3/4"></div>
          <div class="h-3 rounded-full skeleton w-2/5"></div>
          <div class="h-8 rounded-full skeleton"></div>
        </div>
      </div>
    </div>

    <div class="rounded-3xl bg-white border border-orange-100 p-6 shadow-sm flex flex-col items-center justify-center text-center">
      <div class="w-16 h-16 rounded-full bg-paw-orange-soft flex items-center justify-center mb-4">
        <svg class="w-8 h-8 text-paw-orange" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.3 5.2a1 1 0 001 1.3h11.6"/>
        </svg>
      </div>
      <h3 class="font-display font-extrabold text-lg">Giỏ hàng của bạn đang trống</h3>
      <p class="text-sm text-paw-muted mt-1 max-w-xs">Cùng chọn ít đồ xinh cho bé chó mèo nhà mình ngay nhé!</p>
      <a href="<?= e(url('/danh-muc')) ?>" class="mt-4 px-5 py-2 rounded-full bg-paw-orange hover:bg-paw-orange-dark text-white text-sm font-semibold transition">
        Khám phá sản phẩm
      </a>
    </div>
  </div>
</section>
