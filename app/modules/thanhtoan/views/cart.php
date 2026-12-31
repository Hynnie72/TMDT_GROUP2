<?php
/**
 * TV4 – Thanh toán: giao diện trang Giỏ hàng (/gio-hang).
 * Biến nhận từ CartController::index():
 *   $cart           : ['items' => [...], 'summary' => [...], 'notices' => [...]]
 *   $suggestions    : danh sách biến thể gợi ý thêm nhanh vào giỏ
 *   $checkout_ready : true khi đã có CheckoutController
 */
$shippingFeeDefault = (int) config('store.shipping_fee', 25000);
$freeshipThreshold = (int) config('store.freeship_threshold', 400000);
$initialPayload = [
    'cart'           => $cart,
    'suggestions'    => $suggestions ?? [],
    'checkout_ready' => !empty($checkout_ready),
    'urls'           => [
        'cart'     => url('/gio-hang'),
        'add'      => url('/gio-hang/them'),
        'update'   => url('/gio-hang/cap-nhat'),
        'remove'   => url('/gio-hang/xoa'),
        'clear'    => url('/gio-hang/xoa-het'),
        'checkout' => url('/thanh-toan'),
        'catalog'  => url('/danh-muc'),
    ],
];
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
?>

<script type="application/json" id="paw-cart-state"><?= json_encode($initialPayload, $jsonFlags) ?></script>

<section
  class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-8"
  x-data="pawCartPage()"
  x-cloak
>
  <!-- Tiêu đề trang -->
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
    <div>
      <h1 class="font-display font-black text-2xl sm:text-3xl text-paw-ink">Giỏ hàng của bạn</h1>
      <p class="text-sm text-paw-muted mt-1" x-show="items.length > 0">
        Hiện có <strong class="text-paw-ink" x-text="summary.item_count"></strong> sản phẩm hợp lệ
        <span x-show="summary.invalid_count > 0" class="text-red-600 font-medium">
          (<span x-text="summary.invalid_count"></span> sản phẩm cần xóa)
        </span>
      </p>
      <p class="text-sm text-paw-muted mt-1" x-show="items.length === 0">
        Miễn phí giao nội thành TP.HCM cho đơn từ <?= e(format_money($freeshipThreshold)) ?>.
      </p>
    </div>

    <div class="flex items-center gap-3">
      <a
        href="<?= e(url('/danh-muc')) ?>"
        class="inline-flex items-center gap-1.5 text-sm font-semibold text-paw-muted hover:text-paw-orange transition"
      >
        ← Tiếp tục mua sắm
      </a>
      <button
        type="button"
        x-show="items.length > 0"
        @click="clearCart()"
        :disabled="busyAll"
        class="px-4 py-2 rounded-full bg-white border border-red-200 text-red-600 hover:bg-red-50 text-xs font-semibold transition disabled:opacity-50"
      >
        Xóa tất cả
      </button>
    </div>
  </div>

  <!-- Trạng thái giỏ hàng trống -->
  <template x-if="items.length === 0">
    <div class="rounded-3xl bg-white border border-orange-100 p-8 sm:p-12 shadow-sm text-center paw-pattern">
      <div class="w-16 h-16 mx-auto rounded-full bg-paw-orange-soft flex items-center justify-center mb-4">
        <svg class="w-8 h-8 text-paw-orange" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.3 5.2a1 1 0 001 1.3h11.6M9 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
        </svg>
      </div>
      <h2 class="font-display font-extrabold text-xl text-paw-ink">Giỏ hàng của bạn đang trống</h2>
      <p class="text-sm text-paw-muted mt-1.5 max-w-md mx-auto">
        Cùng chọn phụ kiện, cát vệ sinh hay đồ chơi xinh cho bé chó mèo nhà mình ngay nhé!
      </p>
      <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
        <a
          href="<?= e(url('/danh-muc')) ?>"
          class="px-6 py-2.5 rounded-full bg-paw-orange hover:bg-paw-orange-dark text-white text-sm font-semibold shadow-sm transition"
        >
          Khám phá sản phẩm
        </a>
        <a
          href="#goi-y-them-nhanh"
          x-show="suggestions.length > 0"
          class="px-5 py-2.5 rounded-full bg-white border border-orange-200 hover:bg-paw-orange-soft text-paw-ink text-sm font-semibold transition"
        >
          Chọn nhanh bên dưới ↓
        </a>
      </div>
    </div>
  </template>

  <!-- Nội dung giỏ hàng (khi có sản phẩm) -->
  <template x-if="items.length > 0">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <!-- Cột trái: Danh sách sản phẩm -->
      <div class="lg:col-span-8 space-y-3">
        <!-- Cảnh báo nếu có sản phẩm hết hàng / ngừng bán -->
        <div
          x-show="summary.invalid_count > 0"
          class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700 flex items-start gap-2.5"
        >
          <svg class="w-5 h-5 shrink-0 mt-0.5 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
          </svg>
          <span>
            Có <strong x-text="summary.invalid_count"></strong> sản phẩm đã hết hàng hoặc ngừng bán (không cộng vào tổng tiền).
            Vui lòng xóa khỏi giỏ để tiếp tục thanh toán.
          </span>
        </div>

        <!-- Thanh tiến độ miễn phí giao hàng -->
        <div
          class="rounded-2xl border p-4 transition"
          :class="summary.is_freeship ? 'bg-paw-mint-soft border-teal-200' : 'bg-paw-orange-soft border-orange-200'"
        >
          <div class="flex items-center justify-between gap-2 text-xs sm:text-sm">
            <p class="font-medium text-paw-ink" x-show="!summary.is_freeship && summary.subtotal > 0">
              Mua thêm <strong class="text-paw-orange" x-text="formatMoney(summary.freeship_remaining)"></strong>
              để được <strong class="text-paw-mint-dark">Miễn phí giao hàng</strong> nội thành TP.HCM!
            </p>
            <p class="font-semibold text-paw-mint-dark" x-show="summary.is_freeship">
              Đơn hàng của bạn đã đủ điều kiện <strong>Miễn phí giao hàng</strong> nội thành TP.HCM!
            </p>
            <p class="font-medium text-paw-muted" x-show="summary.subtotal === 0">
              Miễn phí giao nội thành cho đơn từ <strong x-text="formatMoney(summary.freeship_threshold)"></strong>.
            </p>
            <span
              class="shrink-0 font-bold text-xs"
              :class="summary.is_freeship ? 'text-paw-mint-dark' : 'text-paw-orange'"
              x-text="summary.freeship_progress + '%'"
            ></span>
          </div>
          <div class="mt-2 h-2 rounded-full bg-white/90 overflow-hidden">
            <div
              class="h-full rounded-full transition-all duration-300"
              :class="summary.is_freeship ? 'bg-paw-mint' : 'bg-paw-orange'"
              :style="'width:' + summary.freeship_progress + '%'"
            ></div>
          </div>
        </div>

        <!-- Từng dòng sản phẩm -->
        <template x-for="item in items" :key="item.variant_id">
          <article
            class="rounded-3xl bg-white border p-4 sm:p-5 shadow-sm transition"
            :class="[
              item.status !== 'ok' ? 'border-red-200 bg-red-50/30' : 'border-orange-100',
              isBusy(item.variant_id) ? 'opacity-65 pointer-events-none' : ''
            ]"
          >
            <div class="flex gap-3.5 sm:gap-4">
              <!-- Ảnh sản phẩm -->
              <div class="w-20 h-20 sm:w-24 sm:h-24 shrink-0 rounded-2xl bg-paw-orange-soft/80 border border-orange-100 overflow-hidden flex items-center justify-center">
                <template x-if="item.image">
                  <img :src="item.image" :alt="item.product_name" class="w-full h-full object-cover">
                </template>
                <template x-if="!item.image">
                  <img src="<?= e(asset('images/logo-icon.svg')) ?>" alt="PawHome" class="w-10 h-10 opacity-60">
                </template>
              </div>

              <!-- Thông tin & thao tác -->
              <div class="flex-1 min-w-0 flex flex-col justify-between gap-3">
                <div class="flex items-start justify-between gap-2">
                  <div class="min-w-0">
                    <h3 class="font-bold text-sm sm:text-base text-paw-ink leading-snug" x-text="item.product_name"></h3>
                    <div class="mt-1 flex flex-wrap items-center gap-1.5 text-xs">
                      <span
                        x-show="item.variant_label"
                        class="px-2.5 py-0.5 rounded-full bg-paw-cream border border-orange-100 text-paw-muted font-medium"
                        x-text="item.variant_label"
                      ></span>
                      <span
                        x-show="item.sku"
                        class="text-[11px] text-stone-400 font-mono"
                        x-text="'SKU: ' + item.sku"
                      ></span>
                      <span
                        x-show="item.status !== 'ok'"
                        class="px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 font-semibold"
                        x-text="item.status_text"
                      ></span>
                      <span
                        x-show="item.status === 'ok' && item.low_stock"
                        class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 font-semibold"
                        x-text="'Chỉ còn ' + item.available + ' sản phẩm'"
                      ></span>
                    </div>
                  </div>

                  <!-- Nút xóa dòng -->
                  <button
                    type="button"
                    @click="removeItem(item)"
                    aria-label="Xóa sản phẩm"
                    title="Xóa khỏi giỏ"
                    class="shrink-0 p-2 rounded-full text-stone-400 hover:text-red-600 hover:bg-red-50 transition"
                  >
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                  </button>
                </div>

                <!-- Đơn giá, bộ chọn số lượng & thành tiền -->
                <div class="flex flex-wrap items-center justify-between gap-3 pt-1 border-t border-orange-50">
                  <!-- Đơn giá -->
                  <div class="flex items-baseline gap-2">
                    <span class="text-sm font-semibold text-paw-ink" x-text="formatMoney(item.unit_price)"></span>
                    <span
                      x-show="item.on_sale"
                      class="text-xs text-stone-400 line-through"
                      x-text="formatMoney(item.list_price)"
                    ></span>
                  </div>

                  <!-- Bộ tăng giảm số lượng -->
                  <div class="flex items-center gap-3 sm:gap-5">
                    <div
                      x-show="item.status === 'ok'"
                      class="inline-flex items-center rounded-full border border-orange-200 bg-paw-cream p-0.5"
                    >
                      <button
                        type="button"
                        @click="decrement(item)"
                        aria-label="Giảm số lượng"
                        class="w-8 h-8 rounded-full inline-flex items-center justify-center text-paw-ink hover:bg-white hover:text-paw-orange font-bold transition"
                      >−</button>
                      <input
                        type="number"
                        inputmode="numeric"
                        min="1"
                        :max="item.max_qty"
                        :value="item.quantity"
                        @change="onQtyInput(item, $event)"
                        aria-label="Số lượng"
                        class="w-12 h-8 text-center bg-transparent text-sm font-bold text-paw-ink focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                      >
                      <button
                        type="button"
                        @click="increment(item)"
                        :disabled="item.quantity >= item.max_qty"
                        aria-label="Tăng số lượng"
                        class="w-8 h-8 rounded-full inline-flex items-center justify-center text-paw-ink hover:bg-white hover:text-paw-orange font-bold transition disabled:opacity-35 disabled:cursor-not-allowed"
                      >+</button>
                    </div>

                    <!-- Thành tiền dòng -->
                    <div class="text-right min-w-[96px]">
                      <p
                        class="font-display font-extrabold text-base sm:text-lg"
                        :class="item.status === 'ok' ? 'text-paw-orange' : 'text-stone-400 line-through'"
                        x-text="formatMoney(item.line_total)"
                      ></p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </article>
        </template>
      </div>

      <!-- Cột phải: Tóm tắt đơn hàng -->
      <aside class="lg:col-span-4 lg:sticky lg:top-24 space-y-4">
        <div class="rounded-3xl bg-white border border-orange-100 p-5 sm:p-6 shadow-sm space-y-4">
          <h2 class="font-display font-extrabold text-lg text-paw-ink">Tóm tắt đơn hàng</h2>

          <dl class="space-y-2.5 text-sm">
            <div class="flex items-center justify-between gap-2">
              <dt class="text-paw-muted">
                Tạm tính (<span x-text="summary.item_count"></span> sản phẩm)
              </dt>
              <dd class="font-semibold text-paw-ink" x-text="formatMoney(summary.subtotal)"></dd>
            </div>

            <div class="flex items-center justify-between gap-2" x-show="summary.saving > 0">
              <dt class="text-paw-muted">Tiết kiệm khuyến mãi</dt>
              <dd class="font-semibold text-emerald-600" x-text="'-' + formatMoney(summary.saving)"></dd>
            </div>

            <div class="flex items-center justify-between gap-2">
              <dt class="text-paw-muted">Phí giao hàng nội thành</dt>
              <dd>
                <span x-show="summary.is_freeship" class="font-bold text-paw-mint-dark">Miễn phí</span>
                <span x-show="!summary.is_freeship" class="font-semibold text-paw-ink" x-text="formatMoney(summary.shipping_fee)"></span>
              </dd>
            </div>
          </dl>

          <div class="border-t border-orange-100 pt-4">
            <div class="flex items-baseline justify-between gap-2">
              <span class="font-bold text-paw-ink">Tổng cộng</span>
              <span class="font-display font-black text-2xl text-paw-orange" x-text="formatMoney(summary.total)"></span>
            </div>
            <p class="text-xs text-paw-muted mt-1">
              Mã giảm giá và điểm tích lũy sẽ được áp dụng ở bước thanh toán.
            </p>
          </div>

          <button
            type="button"
            @click="goCheckout()"
            :disabled="!summary.can_checkout || busyAll"
            class="w-full h-12 rounded-full bg-paw-orange hover:bg-paw-orange-dark text-white text-sm font-bold shadow-sm transition disabled:bg-stone-200 disabled:text-stone-400 disabled:cursor-not-allowed"
          >
            Tiến hành thanh toán
          </button>

          <p x-show="summary.invalid_count > 0" class="text-xs text-red-600 text-center">
            Hãy xóa sản phẩm hết hàng hoặc ngừng bán để mở nút thanh toán.
          </p>

          <!-- Cam kết ngắn gọn -->
          <ul class="pt-3 border-t border-orange-50 space-y-2 text-xs text-paw-muted">
            <li class="flex items-center gap-2">
              <span class="w-5 h-5 rounded-full bg-paw-mint-soft text-paw-mint-dark inline-flex items-center justify-center shrink-0">✓</span>
              <span>Giao nội thành TP.HCM 1–3 ngày (phí <?= e(format_money($shippingFeeDefault)) ?>)</span>
            </li>
            <li class="flex items-center gap-2">
              <span class="w-5 h-5 rounded-full bg-paw-mint-soft text-paw-mint-dark inline-flex items-center justify-center shrink-0">✓</span>
              <span>Miễn phí giao hàng cho đơn từ <?= e(format_money($freeshipThreshold)) ?></span>
            </li>
            <li class="flex items-center gap-2">
              <span class="w-5 h-5 rounded-full bg-paw-mint-soft text-paw-mint-dark inline-flex items-center justify-center shrink-0">✓</span>
              <span>Hỗ trợ thanh toán COD và VNPay an toàn</span>
            </li>
          </ul>
        </div>
      </aside>
    </div>
  </template>

  <!-- Gợi ý sản phẩm thêm nhanh -->
  <div id="goi-y-them-nhanh" x-show="suggestions.length > 0" class="pt-4 space-y-4">
    <div class="flex items-end justify-between gap-3">
      <div>
        <h2 class="font-display font-extrabold text-xl text-paw-ink">Gợi ý thêm vào giỏ</h2>
        <p class="text-xs text-paw-muted mt-0.5">Chọn nhanh sản phẩm còn hàng để gộp đơn và nhận ưu đãi freeship.</p>
      </div>
      <a href="<?= e(url('/danh-muc')) ?>" class="text-xs sm:text-sm font-semibold text-paw-orange hover:underline shrink-0">
        Xem tất cả →
      </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-5">
      <template x-for="sp in suggestions" :key="sp.variant_id">
        <article class="group bg-white rounded-3xl border border-orange-100 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
          <div class="relative aspect-square bg-paw-orange-soft/70 flex items-center justify-center overflow-hidden">
            <template x-if="sp.image">
              <img :src="sp.image" :alt="sp.product_name" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
            </template>
            <template x-if="!sp.image">
              <img src="<?= e(asset('images/logo-icon.svg')) ?>" alt="PawHome" class="w-14 h-14 opacity-55 group-hover:scale-105 transition">
            </template>
            <span
              x-show="sp.variant_label"
              class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full bg-white/95 text-[11px] font-semibold text-paw-ink shadow-sm"
              x-text="sp.variant_label"
            ></span>
          </div>

          <div class="p-3.5 sm:p-4 flex flex-col flex-1">
            <h3 class="text-sm font-semibold text-paw-ink line-clamp-2 leading-snug min-h-[2.5rem]" x-text="sp.product_name"></h3>
            <div class="mt-auto pt-2.5">
              <div class="flex items-baseline gap-2 mb-3">
                <span class="font-display font-extrabold text-base text-paw-orange" x-text="formatMoney(sp.unit_price)"></span>
                <span
                  x-show="sp.on_sale"
                  class="text-xs text-stone-400 line-through"
                  x-text="formatMoney(sp.list_price)"
                ></span>
              </div>
              <button
                type="button"
                @click="addSuggested(sp)"
                :disabled="isBusy(sp.variant_id)"
                class="w-full h-10 rounded-full bg-paw-orange hover:bg-paw-orange-dark text-white text-xs sm:text-sm font-semibold transition disabled:opacity-50"
              >
                <span x-show="!isBusy(sp.variant_id)">+ Thêm vào giỏ</span>
                <span x-show="isBusy(sp.variant_id)">Đang thêm...</span>
              </button>
            </div>
          </div>
        </article>
      </template>
    </div>
  </div>
</section>

<script>
function pawCartPage() {
  const el = document.getElementById('paw-cart-state');
  const init = el ? JSON.parse(el.textContent) : {};

  return {
    items: init.cart?.items || [],
    summary: init.cart?.summary || {
      line_count: 0, item_count: 0, invalid_count: 0,
      subtotal: 0, saving: 0, shipping_fee: 0,
      is_freeship: false, freeship_threshold: 400000,
      freeship_remaining: 0, freeship_progress: 0,
      total: 0, can_checkout: false,
    },
    suggestions: init.suggestions || [],
    checkoutReady: !!init.checkout_ready,
    urls: init.urls || {},
    busyIds: {},
    busyAll: false,

    isBusy(vid) {
      return !!this.busyIds[vid] || this.busyAll;
    },

    formatMoney(amount) {
      const n = Math.round(Number(amount) || 0);
      return n.toLocaleString('vi-VN') + '₫';
    },

    syncBadge(count) {
      const n = Math.max(0, Number(count) || 0);
      document.querySelectorAll('[data-cart-badge]').forEach((badge) => {
        badge.textContent = n;
        badge.classList.toggle('hidden', n <= 0);
      });
    },

    applyPayload(data) {
      if (data?.cart) {
        this.items = data.cart.items || [];
        this.summary = data.cart.summary || this.summary;
      }
      if (Array.isArray(data?.suggestions)) {
        this.suggestions = data.suggestions;
      }
      if (typeof data?.cart_count !== 'undefined') {
        this.syncBadge(data.cart_count);
      }
    },

    async refresh() {
      try {
        const data = await window.pawFetch(this.urls.cart, { method: 'GET' });
        this.applyPayload(data);
      } catch (_) {}
    },

    async addSuggested(sp) {
      const vid = sp.variant_id;
      if (this.isBusy(vid)) return;
      this.busyIds[vid] = true;
      try {
        const data = await window.pawFetch(this.urls.add, {
          method: 'POST',
          body: { variant_id: vid, quantity: 1 },
        });
        this.applyPayload(data);
        window.pawToast(data.level || 'success', data.message || 'Đã thêm vào giỏ hàng.');
      } catch (err) {
        window.pawToast('error', err.message || 'Không thể thêm sản phẩm vào giỏ.');
        await this.refresh();
      } finally {
        delete this.busyIds[vid];
      }
    },

    async updateQty(item, newQty, inputEl = null) {
      const vid = item.variant_id;
      if (this.isBusy(vid)) return;
      this.busyIds[vid] = true;
      try {
        const data = await window.pawFetch(this.urls.update, {
          method: 'POST',
          body: { variant_id: vid, quantity: newQty },
        });
        this.applyPayload(data);
        if (inputEl) {
          const latest = this.items.find((i) => i.variant_id === vid);
          if (latest) inputEl.value = latest.quantity;
        }
        if (data.level === 'warning' && data.message) {
          window.pawToast('warning', data.message);
        }
      } catch (err) {
        window.pawToast('error', err.message || 'Không thể cập nhật số lượng.');
        await this.refresh();
        if (inputEl) {
          const latest = this.items.find((i) => i.variant_id === vid);
          if (latest) inputEl.value = latest.quantity;
        }
      } finally {
        delete this.busyIds[vid];
      }
    },

    increment(item) {
      if (item.quantity >= item.max_qty) return;
      this.updateQty(item, item.quantity + 1);
    },

    async decrement(item) {
      if (item.quantity <= 1) {
        await this.removeItem(item);
        return;
      }
      await this.updateQty(item, item.quantity - 1);
    },

    async onQtyInput(item, event) {
      const raw = parseInt(event.target.value, 10);
      if (Number.isNaN(raw)) {
        event.target.value = item.quantity;
        return;
      }
      if (raw <= 0) {
        const ok = await window.pawConfirm(
          'Xóa sản phẩm khỏi giỏ?',
          `Bạn muốn xóa "${item.product_name}" khỏi giỏ hàng?`,
          'Xóa'
        );
        if (ok) {
          await this.doRemove(item.variant_id);
        } else {
          event.target.value = item.quantity;
        }
        return;
      }
      if (raw === item.quantity) return;
      await this.updateQty(item, raw, event.target);
    },

    async removeItem(item) {
      const ok = await window.pawConfirm(
        'Xóa sản phẩm?',
        `Xóa "${item.product_name}" khỏi giỏ hàng của bạn?`,
        'Xóa'
      );
      if (!ok) return;
      await this.doRemove(item.variant_id);
    },

    async doRemove(vid) {
      if (this.isBusy(vid)) return;
      this.busyIds[vid] = true;
      try {
        const data = await window.pawFetch(this.urls.remove, {
          method: 'POST',
          body: { variant_id: vid },
        });
        this.applyPayload(data);
        window.pawToast(data.level || 'success', data.message || 'Đã xóa khỏi giỏ hàng.');
      } catch (err) {
        window.pawToast('error', err.message || 'Không thể xóa sản phẩm.');
        await this.refresh();
      } finally {
        delete this.busyIds[vid];
      }
    },

    async clearCart() {
      const ok = await window.pawConfirm(
        'Xóa toàn bộ giỏ hàng?',
        'Tất cả sản phẩm đang có trong giỏ sẽ bị xóa.',
        'Xóa hết'
      );
      if (!ok) return;
      this.busyAll = true;
      try {
        const data = await window.pawFetch(this.urls.clear, { method: 'POST' });
        this.applyPayload(data);
        window.pawToast(data.level || 'success', data.message || 'Đã xóa toàn bộ giỏ hàng.');
      } catch (err) {
        window.pawToast('error', err.message || 'Không thể xóa giỏ hàng.');
        await this.refresh();
      } finally {
        this.busyAll = false;
      }
    },

    goCheckout() {
      if (!this.summary.can_checkout) return;
      if (this.checkoutReady) {
        window.location.href = this.urls.checkout;
        return;
      }
      window.pawAlert(
        'info',
        'Trang thanh toán đang hoàn thiện',
        'Bước nhập địa chỉ giao hàng, áp mã giảm giá và chọn COD / VNPay sẽ mở ở phần tiếp theo của TV4.'
      );
    },
  };
}
</script>
