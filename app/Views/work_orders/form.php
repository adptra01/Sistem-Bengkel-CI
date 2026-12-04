<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
  $isEdit = !empty($wo);
  $status = $wo->status ?? 'draft';

  $initCustomerName = old('customer_name', $wo->customer_name ?? ($wo->master_customer_name ?? '')) ?: '';
  $initVehiclePlate = old('vehicle_plate', $wo->vehicle_plate ?? ($wo->master_vehicle_plate ?? '')) ?: '';
  $initCustomerId   = old('customer_id', $wo->customer_id ?? '') ?: '';
  $initVehicleId    = old('vehicle_id', $wo->vehicle_id ?? '') ?: '';

  $stockMap = [];
  foreach ($parts as $p) {
      $stockMap[(int)$p->id] = (int)$p->stock_qty;
  }

  $normalizeService = static function ($r) {
      return [
          'id'    => (int)($r['service_id'] ?? 0),
          'name'  => (string)($r['service_name'] ?? ''),
          'price' => (float)($r['price'] ?? 0),
          'qty'   => (float)($r['qty'] ?? 1),
      ];
  };
  $normalizePart = static function ($r) use ($stockMap) {
      $id = (int)($r['part_id'] ?? 0);
      return [
          'id'    => $id,
          'name'  => (string)($r['part_name'] ?? ''),
          'price' => (float)($r['price'] ?? 0),
          'qty'   => (int)($r['qty'] ?? 1),
          'stock' => $stockMap[$id] ?? 999999,
      ];
  };

  $svcInit = array_map($normalizeService, $svcRows ?: []);
  $partInit = array_map($normalizePart, $partRows ?: []);
  if (is_array(old('services'))) {
      $svcInit = array_map($normalizeService, old('services'));
  }
  if (is_array(old('parts'))) {
      $partInit = array_map($normalizePart, old('parts'));
  }

  $catalogServices = array_map(static fn($s) => [
      'id' => (int)$s->id, 'name' => (string)$s->name, 'price' => (float)$s->price,
  ], $services);
  $catalogParts = array_map(static fn($p) => [
      'id' => (int)$p->id, 'name' => (string)$p->name, 'sku' => (string)($p->sku ?? ''),
      'price' => (float)$p->sell_price, 'stock' => (int)$p->stock_qty,
  ], $parts);

  $customerList = array_map(static fn($c) => [
      'id' => (int)$c->id, 'name' => (string)$c->name, 'phone' => (string)($c->phone ?? ''),
  ], $customers);
  $vehicleList = array_map(static fn($v) => [
      'id' => (int)$v->id, 'customer_id' => (int)$v->customer_id,
      'plate' => (string)$v->plate_number, 'label' => trim(($v->brand ?? '') . ' ' . ($v->model ?? '')),
  ], $vehicles);

  $action = $isEdit ? '/work-orders/' . $wo->id . '/update' : '/work-orders';
  $jsonFlags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT;
  $quick = $quick ?? false;
?>
<div class="max-w-7xl mx-auto" x-data="woForm()">
  <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div class="flex items-center gap-3">
      <a aria-label="Kembali" href="<?= $isEdit ? '/work-orders/'.$wo->id : '/work-orders' ?>" class="p-2 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
      </a>
      <div>
        <div class="text-sm text-slate-500">Work Order</div>
        <div class="flex items-center gap-2">
          <h1 class="text-xl font-bold text-slate-900"><?= $isEdit ? esc($wo->wo_number) : 'Buat Work Order Baru' ?></h1>
          <?php if ($isEdit): ?>
            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200"><?= esc(ucfirst($status)) ?></span>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <div class="hidden md:flex items-center gap-2 text-xs text-slate-500">
      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-medium"><span class="w-4 h-4 rounded-full bg-slate-900 text-white grid place-items-center text-[10px]">1</span>Pilih item</span>
      <span class="text-slate-300">→</span>
      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-medium"><span class="w-4 h-4 rounded-full bg-slate-400 text-white grid place-items-center text-[10px]">2</span>Simpan</span>
      <span class="text-slate-300">→</span>
      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-medium"><span class="w-4 h-4 rounded-full bg-slate-400 text-white grid place-items-center text-[10px]">3</span>Selesai &amp; Invoice</span>
    </div>
  </div>

  <?php if ($quick): ?>
    <div class="mb-4 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
      <span class="font-semibold">Mode cek cepat.</span> Data pelanggan opsional — langsung pilih item, lalu klik <span class="font-semibold">Selesai &amp; Buat Invoice</span>.
    </div>
  <?php endif; ?>

  <form method="post" action="<?= esc($action) ?>" class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <?= csrf_field() ?>
    <input type="hidden" name="request_token" value="<?= esc(bin2hex(random_bytes(16))) ?>">
    <input type="hidden" name="customer_id" :value="customerId || ''">
    <input type="hidden" name="vehicle_id" :value="vehicleId || ''">

    <div class="xl:col-span-2 space-y-6">
      <!-- Pelanggan & kendaraan (opsional) -->
      <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="px-5 py-4 border-b border-slate-100 flex items-start justify-between gap-3">
          <div>
            <h2 class="font-semibold text-slate-900">Pelanggan &amp; Kendaraan</h2>
            <p class="text-sm text-slate-500 mt-0.5">Opsional. Kosongkan untuk pelanggan umum / cek cepat.</p>
          </div>
          <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">Opsional</span>
        </div>
        <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Pelanggan</label>
            <input type="text" name="customer_name" x-model="customerName" @input="matchCustomer()" list="customer-list" autocomplete="off" @keydown.enter.prevent placeholder="Ketik nama, atau biarkan kosong" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-500">
            <p class="text-xs text-slate-500 mt-1">Pilih dari daftar atau ketik nama baru. Nama yang cocok otomatis ditautkan.</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Plat / Kendaraan</label>
            <input type="text" name="vehicle_plate" x-model="vehiclePlate" @input="matchVehicle()" list="vehicle-list" autocomplete="off" @keydown.enter.prevent placeholder="Contoh: B 1234 XYZ" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm uppercase focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-500">
            <p class="text-xs text-slate-500 mt-1">Opsional. Plat yang cocok otomatis mengisi pelanggan.</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Kerja <span class="text-rose-500">*</span></label>
            <input type="date" name="work_date" value="<?= esc(old('work_date', $wo->work_date ?? date('Y-m-d'))) ?>" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-500">
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Keluhan / Catatan Inspeksi</label>
            <textarea name="notes" rows="3" placeholder="Keluhan pelanggan, hasil inspeksi awal..." class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-500"><?= esc(old('notes', $wo->notes ?? '')) ?></textarea>
          </div>
        </div>
      </div>

      <!-- Katalog -->
      <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
          <div>
            <h2 class="font-semibold text-slate-900">Katalog</h2>
            <p class="text-sm text-slate-500 mt-0.5">Klik item untuk menambah ke keranjang.</p>
          </div>
          <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-medium"
                x-text="catalogCount() + ' item'"
                :title="tab === 'service' ? 'Jumlah jasa yang tampil' : 'Jumlah sparepart yang tampil'"></span>
        </div>
        <div class="p-4 border-b border-slate-100 space-y-3">
          <div class="flex items-center gap-1 p-1 rounded-lg bg-slate-100 w-fit">
            <button type="button" @click="tab='service'" :class="tab==='service' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-md text-sm font-medium transition">Jasa</button>
            <button type="button" @click="tab='part'" :class="tab==='part' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-md text-sm font-medium transition">Sparepart</button>
          </div>
          <div class="relative">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="search" x-model="query" @keydown.enter.prevent placeholder="Cari nama atau kode..." class="w-full pl-9 pr-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-500">
          </div>
        </div>

        <div class="p-4 max-h-[30rem] overflow-y-auto">
          <template x-if="tab==='service'">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <template x-for="s in filteredServices()" :key="'cs'+s.id">
                <button type="button" @click="addService(s.id)" class="text-left rounded-lg border border-slate-200 p-4 hover:border-blue-400 hover:bg-blue-50/40 transition group">
                  <div class="flex items-start justify-between gap-2">
                    <div class="font-medium text-slate-900" x-text="s.name"></div>
                    <span x-show="countService(s.id) > 0" x-text="countService(s.id)" class="inline-flex items-center justify-center min-w-[1.25rem] h-5 px-1 rounded-full bg-blue-600 text-white text-[11px] font-semibold"></span>
                  </div>
                  <div class="mt-1 text-sm text-slate-500 tabular-nums" x-text="fmt(s.price)"></div>
                  <div class="mt-2 text-xs font-medium text-blue-600 group-hover:text-blue-700">+ Tambah</div>
                </button>
              </template>
              <div x-show="filteredServices().length===0" class="col-span-full py-10 text-center text-sm text-slate-400">Tidak ada jasa yang cocok.</div>
            </div>
          </template>

          <template x-if="tab==='part'">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <template x-for="p in filteredParts()" :key="'cp'+p.id">
                <button type="button" @click="addPart(p.id)" class="text-left rounded-lg border border-slate-200 p-4 hover:border-blue-400 hover:bg-blue-50/40 transition group">
                  <div class="flex items-start justify-between gap-2">
                    <div class="font-medium text-slate-900" x-text="p.name"></div>
                    <span x-show="countPart(p.id) > 0" x-text="countPart(p.id)" class="inline-flex items-center justify-center min-w-[1.25rem] h-5 px-1 rounded-full bg-blue-600 text-white text-[11px] font-semibold"></span>
                  </div>
                  <div class="mt-1 flex items-center justify-between gap-2">
                    <span class="text-sm text-slate-500 tabular-nums" x-text="fmt(p.price)"></span>
                    <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium" :class="p.stock <= 0 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200'" x-text="'Stok ' + p.stock"></span>
                  </div>
                  <div class="mt-2 text-xs font-medium text-blue-600 group-hover:text-blue-700">+ Tambah</div>
                </button>
              </template>
              <div x-show="filteredParts().length===0" class="col-span-full py-10 text-center text-sm text-slate-400">Tidak ada sparepart yang cocok.</div>
            </div>
          </template>
        </div>
      </div>
    </div>

    <!-- Keranjang -->
    <div class="xl:col-span-1">
      <div class="bg-white rounded-xl border border-slate-200 shadow-sm sticky top-24">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
          <div>
            <h2 class="font-semibold text-slate-900">Keranjang</h2>
            <p class="text-sm text-slate-500 mt-0.5">
              <span x-text="formatQty(totalQty()) + ' item dipilih'"></span>
              <span class="text-slate-400" x-show="cartLines() > 0"
                    x-text="'· ' + cartLines() + ' baris'"></span>
            </p>
          </div>
          <button type="button" @click="clearCart()" x-show="cartLines() > 0" class="text-xs font-medium text-slate-500 hover:text-rose-600">Kosongkan</button>
        </div>

        <div class="max-h-[24rem] overflow-y-auto divide-y divide-slate-100">
          <template x-for="(item, i) in services" :key="'cart-s'+item.id">
            <div class="px-4 py-3">
              <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                  <div class="text-[11px] font-semibold uppercase tracking-wide text-blue-600">Jasa</div>
                  <div class="font-medium text-slate-900 truncate" x-text="item.name"></div>
                  <div class="text-xs text-slate-500 tabular-nums" x-text="fmt(item.price) + ' / unit'"></div>
                </div>
                <button type="button" @click="removeService(i)" aria-label="Hapus jasa" class="p-1 rounded-md text-slate-400 hover:text-rose-600 hover:bg-rose-50">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
              </div>
              <div class="mt-2 flex items-center justify-between gap-2">
                <div class="inline-flex items-center rounded-md border border-slate-200">
                  <button type="button" @click="decService(i)" class="w-8 h-8 grid place-items-center text-slate-500 hover:bg-slate-50 rounded-l-md" aria-label="Kurangi qty">−</button>
                  <input type="number" min="0.01" step="1" x-model.number="item.qty" :name="`services[${i}][qty]`" class="w-14 h-8 border-x border-slate-200 text-center text-sm tabular-nums focus:outline-none">
                  <button type="button" @click="incService(i)" class="w-8 h-8 grid place-items-center text-slate-500 hover:bg-slate-50 rounded-r-md" aria-label="Tambah qty">+</button>
                </div>
                <div class="font-semibold text-slate-900 tabular-nums" x-text="fmt((Number(item.qty)||0) * (Number(item.price)||0))"></div>
              </div>
              <input type="hidden" :name="`services[${i}][service_id]`" :value="item.id">
              <input type="hidden" :name="`services[${i}][service_name]`" :value="item.name">
              <input type="hidden" :name="`services[${i}][price]`" :value="item.price">
            </div>
          </template>

          <template x-for="(item, i) in parts" :key="'cart-p'+item.id">
            <div class="px-4 py-3">
              <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                  <div class="text-[11px] font-semibold uppercase tracking-wide text-indigo-600">Sparepart</div>
                  <div class="font-medium text-slate-900 truncate" x-text="item.name"></div>
                  <div class="text-xs text-slate-500 tabular-nums" x-text="fmt(item.price) + ' / unit · stok ' + item.stock"></div>
                </div>
                <button type="button" @click="removePart(i)" aria-label="Hapus sparepart" class="p-1 rounded-md text-slate-400 hover:text-rose-600 hover:bg-rose-50">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
              </div>
              <div class="mt-2 flex items-center justify-between gap-2">
                <div class="inline-flex items-center rounded-md border border-slate-200">
                  <button type="button" @click="decPart(i)" class="w-8 h-8 grid place-items-center text-slate-500 hover:bg-slate-50 rounded-l-md" aria-label="Kurangi qty">−</button>
                  <input type="number" min="1" step="1" x-model.number="item.qty" :name="`parts[${i}][qty]`" class="w-14 h-8 border-x border-slate-200 text-center text-sm tabular-nums focus:outline-none">
                  <button type="button" @click="incPart(i)" class="w-8 h-8 grid place-items-center text-slate-500 hover:bg-slate-50 rounded-r-md" aria-label="Tambah qty">+</button>
                </div>
                <div class="font-semibold text-slate-900 tabular-nums" x-text="fmt((Number(item.qty)||0) * (Number(item.price)||0))"></div>
              </div>
              <p x-show="stockWarning(item)" class="mt-1.5 text-xs text-rose-600">Qty melebihi stok tersedia (<span x-text="item.stock"></span>).</p>
              <input type="hidden" :name="`parts[${i}][part_id]`" :value="item.id">
              <input type="hidden" :name="`parts[${i}][part_name]`" :value="item.name">
              <input type="hidden" :name="`parts[${i}][price]`" :value="item.price">
            </div>
          </template>

          <div x-show="cartLines()===0" class="px-5 py-12 text-center">
            <div class="mx-auto w-10 h-10 rounded-full bg-slate-100 text-slate-400 grid place-items-center mb-3">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <p class="text-sm text-slate-500">Keranjang masih kosong.</p>
            <p class="text-xs text-slate-400 mt-1">Klik item di katalog untuk menambah.</p>
          </div>
        </div>

        <div class="p-5 border-t border-slate-100">
          <dl class="space-y-2 text-sm">
            <div class="flex justify-between"><dt class="text-slate-500">Subtotal Jasa</dt><dd class="font-medium tabular-nums text-slate-800" x-text="fmt(sumServices())"></dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Subtotal Sparepart</dt><dd class="font-medium tabular-nums text-slate-800" x-text="fmt(sumParts())"></dd></div>
            <div class="pt-3 border-t border-slate-200 flex justify-between items-end">
              <dt class="font-semibold text-slate-700">Total</dt>
              <dd class="text-2xl font-bold tabular-nums text-slate-900" x-text="fmt(total())"></dd>
            </div>
          </dl>

          <div class="mt-4 space-y-2">
            <button type="submit" name="action" value="complete" class="w-full inline-flex justify-center items-center gap-2 px-4 py-2.5 rounded-lg bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 transition">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
              Selesai &amp; Buat Invoice
            </button>
            <button type="submit" name="action" value="save" class="w-full inline-flex justify-center px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition">
              <?= $isEdit ? 'Simpan Perubahan' : 'Simpan sebagai Draft' ?>
            </button>
            <a href="<?= $isEdit ? '/work-orders/'.$wo->id : '/work-orders' ?>" class="w-full inline-flex justify-center px-4 py-2 text-slate-500 text-sm font-medium hover:text-slate-800">Batal</a>
          </div>
          <p class="text-[11px] text-slate-400 mt-3 leading-relaxed">Stok sparepart otomatis dikeluarkan saat invoice dibuat. Draft tidak mengurangi stok.</p>
        </div>
      </div>
    </div>
  </form>

  <datalist id="customer-list">
    <?php foreach ($customers as $c): ?><option value="<?= esc($c->name) ?>"></option><?php endforeach; ?>
  </datalist>
  <datalist id="vehicle-list">
    <?php foreach ($vehicles as $v): ?><option value="<?= esc($v->plate_number) ?>"></option><?php endforeach; ?>
  </datalist>
</div>

<script>
function woForm() {
  return {
    services: <?= json_encode($svcInit, $jsonFlags) ?>,
    parts: <?= json_encode($partInit, $jsonFlags) ?>,
    catalogServices: <?= json_encode($catalogServices, $jsonFlags) ?>,
    catalogParts: <?= json_encode($catalogParts, $jsonFlags) ?>,
    customers: <?= json_encode($customerList, $jsonFlags) ?>,
    vehicles: <?= json_encode($vehicleList, $jsonFlags) ?>,
    customerName: <?= json_encode($initCustomerName, $jsonFlags) ?>,
    vehiclePlate: <?= json_encode($initVehiclePlate, $jsonFlags) ?>,
    customerId: <?= json_encode($initCustomerId, $jsonFlags) ?>,
    vehicleId: <?= json_encode($initVehicleId, $jsonFlags) ?>,
    tab: 'service',
    query: '',

    init() {
      this.parts.forEach((p) => {
        const match = this.catalogParts.find((c) => c.id === p.id);
        if (match) p.stock = match.stock;
      });
      if (this.customerName && !this.customerId) this.matchCustomer();
      if (this.vehiclePlate && !this.vehicleId) this.matchVehicle();
    },

    matchCustomer() {
      const name = (this.customerName || '').trim().toLowerCase();
      const found = name ? this.customers.find((c) => c.name.trim().toLowerCase() === name) : null;
      this.customerId = found ? found.id : '';
      if (found) this.customerName = found.name;
    },

    matchVehicle() {
      const normalize = (value) => (value || '').trim().toUpperCase().replace(/\s+/g, ' ');
      const plate = normalize(this.vehiclePlate);
      const found = plate ? this.vehicles.find((v) => normalize(v.plate) === plate) : null;
      this.vehicleId = found ? found.id : '';
      if (found) {
        this.vehiclePlate = found.plate;
        const owner = this.customers.find((c) => c.id === found.customer_id);
        if (owner) {
          this.customerId = owner.id;
          this.customerName = owner.name;
        }
      }
    },

    filteredServices() {
      const q = (this.query || '').trim().toLowerCase();
      return this.catalogServices.filter((s) => !q || s.name.toLowerCase().includes(q));
    },

    filteredParts() {
      const q = (this.query || '').trim().toLowerCase();
      return this.catalogParts.filter((p) => !q || p.name.toLowerCase().includes(q) || (p.sku || '').toLowerCase().includes(q));
    },

    addService(id) {
      const service = this.catalogServices.find((s) => s.id === id);
      if (!service) return;
      const existing = this.services.find((s) => s.id === id);
      if (existing) { existing.qty = Number(existing.qty) + 1; return; }
      this.services.push({ id: service.id, name: service.name, price: service.price, qty: 1 });
    },

    addPart(id) {
      const part = this.catalogParts.find((p) => p.id === id);
      if (!part) return;
      const existing = this.parts.find((p) => p.id === id);
      if (existing) { existing.qty = Number(existing.qty) + 1; return; }
      this.parts.push({ id: part.id, name: part.name, price: part.price, qty: 1, stock: part.stock });
    },

    incService(i) { this.services[i].qty = Number(this.services[i].qty) + 1; },
    decService(i) { this.services[i].qty = Math.max(0.01, Number(this.services[i].qty) - 1); },
    removeService(i) { this.services.splice(i, 1); },
    incPart(i) { this.parts[i].qty = Number(this.parts[i].qty) + 1; },
    decPart(i) { this.parts[i].qty = Math.max(1, Number(this.parts[i].qty) - 1); },
    removePart(i) { this.parts.splice(i, 1); },

    countService(id) { const row = this.services.find((s) => s.id === id); return row ? row.qty : 0; },
    countPart(id) { const row = this.parts.find((p) => p.id === id); return row ? row.qty : 0; },

    sumServices() { return this.services.reduce((total, row) => total + (Number(row.qty) || 0) * (Number(row.price) || 0), 0); },
    sumParts() { return this.parts.reduce((total, row) => total + (Number(row.qty) || 0) * (Number(row.price) || 0), 0); },
    total() { return this.sumServices() + this.sumParts(); },

    // Number of cart rows (distinct services/parts).
    cartLines() { return this.services.length + this.parts.length; },

    // Total quantity of all units in the cart, matching the qty badges in the catalog.
    totalQty() {
      return [...this.services, ...this.parts].reduce(
        (sum, row) => sum + (Number(row.qty) || 0),
        0
      );
    },

    // Number of items visible in the active catalog tab.
    catalogCount() {
      return this.tab === 'service' ? this.filteredServices().length : this.filteredParts().length;
    },

    clearCart() { this.services = []; this.parts = []; },
    stockWarning(row) { return Number(row.qty) > Number(row.stock); },

    formatQty(value) {
      const num = Number(value) || 0;
      return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(num);
    },

    fmt(value) {
      return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(Number(value) || 0));
    }
  };
}
</script>
<?= $this->endSection() ?>
