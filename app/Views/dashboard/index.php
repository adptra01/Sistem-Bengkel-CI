<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
  $fmt = fn($n) => 'Rp ' . number_format((float)$n, 0, ',', '.');
  $statusMap = [
    'draft' => ['label'=>'Draft','class'=>'bg-slate-100 text-slate-700'],
    'pending' => ['label'=>'Dikerjakan','class'=>'bg-amber-100 text-amber-800'],
    'in_progress' => ['label'=>'Dikerjakan','class'=>'bg-blue-100 text-blue-800'],
    'completed' => ['label'=>'Selesai','class'=>'bg-emerald-100 text-emerald-800'],
    'invoiced' => ['label'=>'Invoiced','class'=>'bg-indigo-100 text-indigo-800'],
    'cancelled' => ['label'=>'Batal','class'=>'bg-rose-100 text-rose-800'],
  ];
  $totalRev = (float)$serviceRev + (float)$partRev;
  $svcPct = $totalRev > 0 ? round(($serviceRev / $totalRev) * 100) : 0;
  $partPct = $totalRev > 0 ? 100 - $svcPct : 0;
?>

<!-- KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
  <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <div class="flex items-center justify-between">
      <div class="text-sm font-medium text-slate-500">Pendapatan Hari Ini</div>
      <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 grid place-items-center">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      </div>
    </div>
    <div class="mt-3 text-2xl font-bold text-slate-900 tabular-nums"><?= $fmt($salesToday) ?></div>
    <div class="mt-1 text-xs text-slate-400">Invoice terbayar <?= esc($today) ?></div>
  </div>
  <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <div class="flex items-center justify-between">
      <div class="text-sm font-medium text-slate-500">Servis Aktif</div>
      <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 grid place-items-center">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
      </div>
    </div>
    <div class="mt-3 text-2xl font-bold text-slate-900 tabular-nums"><?= (int)$activeWOCount ?></div>
    <div class="mt-1 text-xs text-slate-400">WO draft / pending / dikerjakan</div>
  </div>
  <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <div class="flex items-center justify-between">
      <div class="text-sm font-medium text-slate-500">Invoice Belum Lunas</div>
      <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 grid place-items-center">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
      </div>
    </div>
    <div class="mt-3 text-2xl font-bold text-slate-900 tabular-nums"><?= $fmt($unpaid) ?></div>
    <div class="mt-1 text-xs text-slate-400">Total tagihan unpaid + partial</div>
  </div>
  <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <div class="flex items-center justify-between">
      <div class="text-sm font-medium text-slate-500">Stok Menipis</div>
      <div class="w-10 h-10 rounded-lg bg-rose-50 text-rose-600 grid place-items-center">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
      </div>
    </div>
    <div class="mt-3 text-2xl font-bold text-slate-900 tabular-nums"><?= (int)$lowStockCount ?></div>
    <div class="mt-1 text-xs text-slate-400">Part di bawah atau sama dengan minimum</div>
  </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
  <!-- Active WOs -->
  <div class="xl:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
      <div>
        <h2 class="font-semibold text-slate-900">Work Order Aktif</h2>
        <p class="text-xs text-slate-500 mt-0.5">Draft, pending, dan sedang dikerjakan</p>
      </div>
      <a href="/work-orders" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Lihat semua</a>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
          <tr>
            <th class="text-left font-medium px-5 py-3">No. WO</th>
            <th class="text-left font-medium px-4 py-3">Kendaraan</th>
            <th class="text-left font-medium px-4 py-3">Pelanggan</th>
            <th class="text-left font-medium px-4 py-3">Status</th>
            <th class="text-right font-medium px-5 py-3">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($activeWOs as $wo): $st = $statusMap[$wo->status] ?? ['label'=>$wo->status,'class'=>'bg-slate-100 text-slate-700']; ?>
          <tr class="hover:bg-slate-50/60">
            <td class="px-5 py-3 font-medium text-slate-900 whitespace-nowrap"><?= esc($wo->wo_number) ?></td>
            <td class="px-4 py-3 whitespace-nowrap">
              <div class="font-medium text-slate-800"><?= esc($wo->vehicle_display_plate ?: 'Tanpa kendaraan') ?></div>
            </td>
            <td class="px-4 py-3 text-slate-600"><?= esc($wo->customer_display_name ?: 'Pelanggan Umum') ?></td>
            <td class="px-4 py-3"><span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium <?= $st['class'] ?>"><?= esc($st['label']) ?></span></td>
            <td class="px-5 py-3 text-right"><a href="/work-orders/<?= esc($wo->id) ?>" class="text-blue-600 hover:text-blue-700 font-medium">Detail</a></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($activeWOs)): ?>
          <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">Tidak ada work order aktif saat ini.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Right column -->
  <div class="space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="font-semibold text-slate-900">Stok Kritis</h2>
        <a href="/inventory" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Inventory</a>
      </div>
      <div class="divide-y divide-slate-100">
        <?php foreach ($lowStock as $p): ?>
        <div class="px-5 py-3 flex items-center justify-between gap-3">
          <div class="min-w-0">
            <div class="text-sm font-medium text-slate-800 truncate"><?= esc($p->name) ?></div>
            <div class="text-xs text-slate-500">Min. <?= esc((string)$p->min_stock) ?> · Sisa <span class="text-rose-600 font-semibold tabular-nums"><?= esc((string)$p->stock_qty) ?></span></div>
          </div>
          <a href="/inventory/in" class="shrink-0 text-xs font-medium px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200">Restock</a>
        </div>
        <?php endforeach; ?>
        <?php if (empty($lowStock)): ?>
        <div class="px-5 py-8 text-center text-sm text-slate-500">Semua stok aman.</div>
        <?php endif; ?>
      </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
      <h2 class="font-semibold text-slate-900">Pendapatan Minggu Ini</h2>
      <p class="text-xs text-slate-500 mt-0.5"><?= esc($weekStart) ?> s/d <?= esc($today) ?></p>
      <div class="mt-4 space-y-4">
        <div>
          <div class="flex justify-between text-sm mb-1.5"><span class="text-slate-600">Jasa Servis</span><span class="font-semibold text-slate-900 tabular-nums"><?= $fmt($serviceRev) ?></span></div>
          <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden"><div class="h-full bg-blue-600 rounded-full" style="width:<?= $svcPct ?>%"></div></div>
        </div>
        <div>
          <div class="flex justify-between text-sm mb-1.5"><span class="text-slate-600">Sparepart</span><span class="font-semibold text-slate-900 tabular-nums"><?= $fmt($partRev) ?></span></div>
          <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden"><div class="h-full bg-emerald-500 rounded-full" style="width:<?= $partPct ?>%"></div></div>
        </div>
        <div class="pt-3 border-t border-slate-100 flex justify-between text-sm">
          <span class="font-medium text-slate-700">Total</span>
          <span class="font-bold text-slate-900 tabular-nums"><?= $fmt($totalRev) ?></span>
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
