<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
  $fmt = fn($n) => 'Rp ' . number_format((float)$n, 0, ',', '.');
  $statusMap = [
    'paid' => ['label'=>'Lunas','class'=>'bg-emerald-50 text-emerald-800 border-emerald-200'],
    'partial' => ['label'=>'Sebagian','class'=>'bg-amber-50 text-amber-800 border-amber-200'],
    'unpaid' => ['label'=>'Belum Lunas','class'=>'bg-rose-50 text-rose-800 border-rose-200'],
    'cancelled' => ['label'=>'Batal','class'=>'bg-slate-100 text-slate-600 border-slate-200'],
  ];
?>
<div class="max-w-7xl mx-auto">
  <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900">Laporan</h1>
      <p class="text-sm text-slate-500 mt-0.5">Ringkasan penjualan, piutang, dan stok.</p>
    </div>
    <a href="/reports/export?start_date=<?= esc($startDate) ?>&end_date=<?= esc($endDate) ?>" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
      Export CSV
    </a>
  </div>

  <form method="get" action="/reports" class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 mb-6 flex flex-wrap gap-3 items-end">
    <div>
      <label class="block text-sm font-medium text-slate-700 mb-1.5">Dari Tanggal</label>
      <input type="date" name="start_date" value="<?= esc($startDate) ?>" class="rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500">
    </div>
    <div>
      <label class="block text-sm font-medium text-slate-700 mb-1.5">Sampai Tanggal</label>
      <input type="date" name="end_date" value="<?= esc($endDate) ?>" class="rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500">
    </div>
    <button type="submit" class="px-4 py-2 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">Terapkan</button>
  </form>

  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
      <div class="text-sm font-medium text-slate-500">Total Penjualan</div>
      <div class="mt-2 text-2xl font-bold tabular-nums text-slate-900"><?= $fmt($totalSales) ?></div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
      <div class="text-sm font-medium text-slate-500">Total Dibayar</div>
      <div class="mt-2 text-2xl font-bold tabular-nums text-emerald-700"><?= $fmt($totalPaid) ?></div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
      <div class="text-sm font-medium text-slate-500">Belum Dibayar</div>
      <div class="mt-2 text-2xl font-bold tabular-nums text-rose-600"><?= $fmt($unpaid) ?></div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
      <div class="text-sm font-medium text-slate-500">Jumlah Invoice</div>
      <div class="mt-2 text-2xl font-bold tabular-nums text-slate-900"><?= (int)$invoiceCount ?></div>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="px-5 py-4 border-b border-slate-100"><h2 class="font-semibold text-slate-900">Part Terlaris</h2></div>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-slate-50 text-slate-600"><tr><th class="text-left font-medium px-5 py-3">Part</th><th class="text-right font-medium px-4 py-3">Qty</th><th class="text-right font-medium px-5 py-3">Pendapatan</th></tr></thead>
          <tbody class="divide-y divide-slate-100">
          <?php foreach ($topParts as $part): ?>
            <tr><td class="px-5 py-3 text-slate-800"><?= esc($part->name) ?></td><td class="px-4 py-3 text-right tabular-nums"><?= esc((string)(float)$part->qty_sold) ?></td><td class="px-5 py-3 text-right font-medium tabular-nums"><?= $fmt($part->revenue) ?></td></tr>
          <?php endforeach; ?>
          <?php if (empty($topParts)): ?><tr><td colspan="3" class="px-5 py-10 text-center text-slate-500">Belum ada data.</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="px-5 py-4 border-b border-slate-100"><h2 class="font-semibold text-slate-900">Stok Minimum</h2></div>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-slate-50 text-slate-600"><tr><th class="text-left font-medium px-5 py-3">Part</th><th class="text-left font-medium px-4 py-3">SKU</th><th class="text-right font-medium px-4 py-3">Stok</th><th class="text-right font-medium px-5 py-3">Min</th></tr></thead>
          <tbody class="divide-y divide-slate-100">
          <?php foreach ($lowStockParts as $part): ?>
            <tr><td class="px-5 py-3 text-slate-800"><?= esc($part->name) ?></td><td class="px-4 py-3 font-mono text-xs text-slate-500"><?= esc($part->sku ?? '-') ?></td><td class="px-4 py-3 text-right font-semibold tabular-nums text-rose-600"><?= esc((string)$part->stock_qty) ?></td><td class="px-5 py-3 text-right tabular-nums text-slate-500"><?= esc((string)$part->min_stock) ?></td></tr>
          <?php endforeach; ?>
          <?php if (empty($lowStockParts)): ?><tr><td colspan="4" class="px-5 py-10 text-center text-slate-500">Semua stok aman.</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100"><h2 class="font-semibold text-slate-900">Invoice Terbaru</h2></div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600"><tr>
          <th class="text-left font-medium px-5 py-3">No. Invoice</th>
          <th class="text-left font-medium px-4 py-3">Tanggal</th>
          <th class="text-left font-medium px-4 py-3">Pelanggan</th>
          <th class="text-right font-medium px-4 py-3">Total</th>
          <th class="text-right font-medium px-4 py-3">Dibayar</th>
          <th class="text-left font-medium px-5 py-3">Status</th>
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
        <?php foreach ($recentInvoices as $inv): $st = $statusMap[$inv->status] ?? ['label'=>ucfirst($inv->status),'class'=>'bg-slate-100 text-slate-600 border-slate-200']; ?>
          <tr class="hover:bg-slate-50/60">
            <td class="px-5 py-3 font-medium"><a class="text-slate-900 hover:text-blue-600" href="/invoices/<?= esc((string)$inv->id) ?>"><?= esc($inv->invoice_number ?? '-') ?></a></td>
            <td class="px-4 py-3 text-slate-600 whitespace-nowrap"><?= esc($inv->invoice_date ?? '-') ?></td>
            <td class="px-4 py-3 text-slate-700"><?= esc($inv->customer_name ?: 'Pelanggan Umum') ?></td>
            <td class="px-4 py-3 text-right font-medium tabular-nums"><?= $fmt($inv->total) ?></td>
            <td class="px-4 py-3 text-right tabular-nums text-slate-600"><?= $fmt($inv->paid_amount) ?></td>
            <td class="px-5 py-3"><span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium border <?= $st['class'] ?>"><?= esc($st['label']) ?></span></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($recentInvoices)): ?><tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada data.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
