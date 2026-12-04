<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
  $fmt = fn($n) => 'Rp ' . number_format((float)$n, 0, ',', '.');
  $remaining = (float)$inv->total - (float)$inv->paid_amount;
  $statusMap = [
    'paid' => ['label'=>'PAID','class'=>'bg-emerald-50 text-emerald-800 border-emerald-200'],
    'partial' => ['label'=>'PARTIAL','class'=>'bg-amber-50 text-amber-800 border-amber-200'],
    'unpaid' => ['label'=>'UNPAID','class'=>'bg-rose-50 text-rose-800 border-rose-200'],
    'cancelled' => ['label'=>'CANCELLED','class'=>'bg-slate-100 text-slate-600 border-slate-200'],
  ];
  $st = $statusMap[$inv->status] ?? ['label'=>strtoupper($inv->status),'class'=>'bg-slate-100 text-slate-600 border-slate-200'];
  $services = array_values(array_filter($items, fn($i) => $i->item_type === 'service'));
  $parts = array_values(array_filter($items, fn($i) => $i->item_type !== 'service'));
  $svcTotal = 0; foreach ($services as $i) $svcTotal += (float)$i->subtotal;
  $partTotal = 0; foreach ($parts as $i) $partTotal += (float)$i->subtotal;
?>
<div class="max-w-6xl mx-auto space-y-6" x-data="{ payOpen: false, amount: <?= (float)$remaining ?>, cash: 0 }">
  <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
    <div class="flex items-start gap-3">
      <a aria-label="Kembali" href="/invoices" class="mt-0.5 p-2 rounded-md border border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
      </a>
      <div>
        <div class="flex items-center gap-2 flex-wrap">
          <h1 class="text-2xl font-bold tracking-tight text-slate-900"><?= esc($inv->invoice_number) ?></h1>
          <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border <?= $st['class'] ?>"><?= esc($st['label']) ?></span>
          <?php if ($inv->work_order_id): ?>
            <a href="/work-orders/<?= esc($inv->work_order_id) ?>" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200 hover:bg-slate-200">Ref WO</a>
          <?php else: ?>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">Penjualan Langsung</span>
          <?php endif; ?>
        </div>
        <div class="mt-1 text-sm text-slate-500"><?= esc($inv->customer_display_name ?: 'Pelanggan Umum') ?> · <span class="font-medium text-slate-700"><?= esc($inv->vehicle_display_plate ?: 'Tanpa kendaraan') ?></span> · <?= esc($inv->invoice_date) ?></div>
      </div>
    </div>
    <div class="flex flex-wrap gap-2">
      <a href="/invoices/<?= $inv->id ?>/print" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-md border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zM7 9V5a2 2 0 012-2h6a2 2 0 012 2v4"/></svg>
        Cetak Nota
      </a>
      <?php if ($inv->status !== 'paid' && $inv->status !== 'cancelled'): ?>
        <button @click="payOpen = true" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
          Catat Pembayaran
        </button>
      <?php endif; ?>
    </div>
  </div>

  <!-- Invoice card -->
  <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="p-6 sm:p-8 border-b border-slate-100 flex flex-col sm:flex-row sm:justify-between gap-6">
      <div>
        <div class="flex items-center gap-3 mb-3">
          <div class="w-10 h-10 rounded-lg bg-slate-900 text-white font-extrabold grid place-items-center text-sm">SB</div>
          <div>
            <div class="font-bold text-slate-900">Sistem Bengkel</div>
            <div class="text-xs text-slate-500">POS & Service Workshop</div>
          </div>
        </div>
        <div class="text-sm text-slate-600">No. Invoice <span class="font-medium text-slate-900"><?= esc($inv->invoice_number) ?></span></div>
        <div class="text-sm text-slate-600">Tanggal <span class="font-medium text-slate-900"><?= esc($inv->invoice_date) ?></span></div>
      </div>
      <div class="sm:text-right">
        <div class="text-xs uppercase tracking-wide text-slate-400 font-semibold mb-1">Ditagihkan kepada</div>
        <div class="font-semibold text-slate-900"><?= esc($inv->customer_display_name ?: 'Pelanggan Umum') ?></div>
        <div class="text-sm text-slate-600"><?= esc($inv->vehicle_display_plate ?: 'Tanpa kendaraan') ?></div>
        <?php if ($inv->work_order_id): ?><div class="text-xs text-slate-500 mt-1">Ref. Work Order #<?= esc($inv->work_order_id) ?></div><?php endif; ?>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
          <tr>
            <th class="text-left font-medium px-6 py-3">Item</th>
            <th class="text-left font-medium px-4 py-3">Tipe</th>
            <th class="text-right font-medium px-4 py-3">Qty</th>
            <th class="text-right font-medium px-4 py-3">Harga</th>
            <th class="text-right font-medium px-6 py-3">Total</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php if (!empty($services)): ?>
            <tr class="bg-slate-50/70"><td colspan="5" class="px-6 py-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Rincian Jasa Servis</td></tr>
            <?php foreach ($services as $it): ?>
            <tr>
              <td class="px-6 py-3 text-slate-800"><?= esc($it->name) ?></td>
              <td class="px-4 py-3"><span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700">Jasa</span></td>
              <td class="px-4 py-3 text-right tabular-nums"><?= esc($it->qty) ?></td>
              <td class="px-4 py-3 text-right tabular-nums"><?= $fmt($it->price) ?></td>
              <td class="px-6 py-3 text-right font-medium tabular-nums"><?= $fmt($it->subtotal) ?></td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
          <?php if (!empty($parts)): ?>
            <tr class="bg-slate-50/70"><td colspan="5" class="px-6 py-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Rincian Sparepart</td></tr>
            <?php foreach ($parts as $it): ?>
            <tr>
              <td class="px-6 py-3 text-slate-800"><?= esc($it->name) ?></td>
              <td class="px-4 py-3"><span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700">Part</span></td>
              <td class="px-4 py-3 text-right tabular-nums"><?= esc($it->qty) ?></td>
              <td class="px-4 py-3 text-right tabular-nums"><?= $fmt($it->price) ?></td>
              <td class="px-6 py-3 text-right font-medium tabular-nums"><?= $fmt($it->subtotal) ?></td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
          <?php if (empty($items)): ?><tr><td colspan="5" class="px-6 py-10 text-center text-slate-500">Tidak ada item.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="p-6 sm:p-8 bg-slate-50/60 border-t border-slate-100 flex justify-end">
      <div class="w-full sm:w-80 space-y-2 text-sm">
        <div class="flex justify-between"><span class="text-slate-500">Subtotal Jasa</span><span class="font-medium tabular-nums"><?= $fmt($svcTotal) ?></span></div>
        <div class="flex justify-between"><span class="text-slate-500">Subtotal Sparepart</span><span class="font-medium tabular-nums"><?= $fmt($partTotal) ?></span></div>
        <div class="flex justify-between border-t border-slate-200 pt-2"><span class="font-semibold text-slate-700">Grand Total</span><span class="font-bold text-lg tabular-nums"><?= $fmt($inv->total) ?></span></div>
        <div class="flex justify-between"><span class="text-slate-500">Sudah Dibayar</span><span class="font-medium tabular-nums text-emerald-700"><?= $fmt($inv->paid_amount) ?></span></div>
        <div class="flex justify-between border-t border-slate-200 pt-2"><span class="font-semibold text-slate-700">Sisa Tagihan</span><span class="font-bold text-lg tabular-nums <?= $remaining > 0 ? 'text-rose-600' : 'text-emerald-700' ?>"><?= $fmt($remaining) ?></span></div>
      </div>
    </div>
  </div>

  <!-- Payment history -->
  <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100"><h2 class="font-semibold text-slate-900">Riwayat Pembayaran</h2></div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600"><tr><th class="text-left font-medium px-5 py-3">Tanggal</th><th class="text-left font-medium px-4 py-3">Metode</th><th class="text-left font-medium px-4 py-3">Catatan</th><th class="text-right font-medium px-5 py-3">Jumlah</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($payments as $p): ?>
          <tr><td class="px-5 py-3 text-slate-600"><?= esc($p->payment_date) ?></td><td class="px-4 py-3"><span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-700 capitalize"><?= esc($p->method) ?></span></td><td class="px-4 py-3 text-slate-500"><?= esc($p->note ?: '-') ?></td><td class="px-5 py-3 text-right font-medium tabular-nums"><?= $fmt($p->amount) ?></td></tr>
          <?php endforeach; ?>
          <?php if (empty($payments)): ?><tr><td colspan="4" class="px-5 py-10 text-center text-slate-500">Belum ada pembayaran.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Payment modal -->
  <div x-cloak x-show="payOpen" class="fixed inset-0 z-50 flex items-end sm:items-center justify-center">
    <div x-show="payOpen" x-transition.opacity class="absolute inset-0 bg-slate-900/50" @click="payOpen=false"></div>
    <div x-show="payOpen" x-transition class="relative w-full sm:max-w-md bg-white rounded-t-2xl sm:rounded-xl shadow-xl border border-slate-200 p-5 sm:p-6">
      <div class="flex items-start justify-between mb-4">
        <div>
          <h2 class="text-lg font-semibold text-slate-900">Catat Pembayaran</h2>
          <p class="text-sm text-slate-500">Sisa tagihan <span class="font-medium text-slate-800 tabular-nums"><?= $fmt($remaining) ?></span></p>
        </div>
        <button @click="payOpen=false" aria-label="Tutup modal pembayaran" class="p-1.5 rounded-md text-slate-400 hover:text-slate-700 hover:bg-slate-100">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>
      <form method="post" action="/invoices/<?= $inv->id ?>/pay" class="space-y-4">
        <?= csrf_field() ?>
        <input type="hidden" name="request_token" value="<?= bin2hex(random_bytes(16)) ?>">
        <div>
          <div class="flex items-center justify-between mb-1.5">
            <label class="block text-sm font-medium text-slate-700">Nominal Bayar</label>
            <button type="button" @click="amount = <?= (float)$remaining ?>" class="text-xs font-medium text-blue-600 hover:text-blue-700">Bayar Lunas</button>
          </div>
          <input type="number" step="0.01" min="0.01" max="<?= (float)$remaining ?>" name="amount" x-model.number="amount" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500">
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1.5">Metode Pembayaran</label>
          <div class="grid grid-cols-2 gap-3">
            <label class="cursor-pointer">
              <input type="radio" name="method" value="cash" class="peer sr-only" checked>
              <div class="rounded-lg border border-slate-200 p-3 text-center peer-checked:border-slate-900 peer-checked:bg-slate-900 peer-checked:text-white transition">
                <div class="text-sm font-semibold">Tunai</div>
                <div class="text-xs opacity-70">Cash</div>
              </div>
            </label>
            <label class="cursor-pointer">
              <input type="radio" name="method" value="debit" class="peer sr-only">
              <div class="rounded-lg border border-slate-200 p-3 text-center peer-checked:border-slate-900 peer-checked:bg-slate-900 peer-checked:text-white transition">
                <div class="text-sm font-semibold">Non-Tunai</div>
                <div class="text-xs opacity-70">Transfer / Debit</div>
              </div>
            </label>
          </div>
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1.5">Uang Diterima (opsional)</label>
          <input type="number" step="0.01" min="0" x-model.number="cash" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500" placeholder="Untuk hitung kembalian">
          <div class="mt-1.5 text-sm text-slate-500" x-show="cash > 0">Kembalian: <span class="font-semibold tabular-nums" :class="cash >= amount ? 'text-emerald-700' : 'text-rose-600'" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(Math.max(0, cash - amount))"></span></div>
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1.5">Catatan</label>
          <input name="note" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500" placeholder="Opsional">
        </div>
        <div class="flex gap-2 pt-1">
          <button type="submit" class="flex-1 px-4 py-2.5 rounded-md bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800">Simpan Pembayaran</button>
          <button type="button" @click="payOpen=false" class="px-4 py-2.5 rounded-md border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
