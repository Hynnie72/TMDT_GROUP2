<div class="space-y-6">
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="rounded-3xl bg-white border border-orange-100 p-5 shadow-sm">
      <p class="text-xs font-semibold text-paw-muted">Đơn chờ xác nhận</p>
      <p class="font-display font-black text-3xl text-paw-orange mt-1">12</p>
      <p class="text-[11px] text-emerald-600 mt-1">Số liệu mẫu</p>
    </div>
    <div class="rounded-3xl bg-white border border-orange-100 p-5 shadow-sm">
      <p class="text-xs font-semibold text-paw-muted">Đơn chờ đóng gói</p>
      <p class="font-display font-black text-3xl text-paw-mint-dark mt-1">8</p>
      <p class="text-[11px] text-paw-muted mt-1">Số liệu mẫu</p>
    </div>
    <div class="rounded-3xl bg-white border border-orange-100 p-5 shadow-sm">
      <p class="text-xs font-semibold text-paw-muted">Sản phẩm sắp hết</p>
      <p class="font-display font-black text-3xl text-amber-500 mt-1">5</p>
      <p class="text-[11px] text-paw-muted mt-1">Số liệu mẫu</p>
    </div>
    <div class="rounded-3xl bg-white border border-orange-100 p-5 shadow-sm">
      <p class="text-xs font-semibold text-paw-muted">Đổi trả chờ duyệt</p>
      <p class="font-display font-black text-3xl text-rose-500 mt-1">2</p>
      <p class="text-[11px] text-paw-muted mt-1">Số liệu mẫu</p>
    </div>
  </div>

  <div class="rounded-3xl bg-white border border-orange-100 p-6 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
      <h2 class="font-display font-extrabold text-lg">Bảng mẫu danh sách đơn hàng</h2>
      <a href="<?= e(url('/mau-giao-dien')) ?>" class="text-xs font-semibold text-paw-orange hover:underline">← Về mẫu giao diện khách hàng</a>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left">
        <thead class="text-xs uppercase text-stone-400 border-b border-orange-100">
          <tr>
            <th class="py-3 pr-4">Mã đơn</th>
            <th class="py-3 pr-4">Khách hàng</th>
            <th class="py-3 pr-4">Tổng tiền</th>
            <th class="py-3 pr-4">Trạng thái</th>
            <th class="py-3 text-right">Thao tác</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-orange-50">
          <tr>
            <td class="py-3 pr-4 font-semibold">#PH-1001</td>
            <td class="py-3 pr-4">Nguyễn Minh Anh</td>
            <td class="py-3 pr-4 font-semibold text-paw-orange"><?= e(format_money(345000)) ?></td>
            <td class="py-3 pr-4"><span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">Chờ xác nhận</span></td>
            <td class="py-3 text-right"><button type="button" onclick="pawToast('success', 'Đã mở đơn mẫu #PH-1001')" class="px-3.5 py-1.5 rounded-full bg-paw-orange-soft text-paw-orange text-xs font-semibold hover:bg-orange-100">Xử lý</button></td>
          </tr>
          <tr>
            <td class="py-3 pr-4 font-semibold">#PH-1002</td>
            <td class="py-3 pr-4">Trần Quốc Bảo</td>
            <td class="py-3 pr-4 font-semibold text-paw-orange"><?= e(format_money(520000)) ?></td>
            <td class="py-3 pr-4"><span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">Đã giao</span></td>
            <td class="py-3 text-right"><button type="button" onclick="pawToast('info', 'Đơn đã hoàn tất mẫu')" class="px-3.5 py-1.5 rounded-full bg-stone-100 text-paw-muted text-xs font-semibold hover:bg-stone-200">Xem</button></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
