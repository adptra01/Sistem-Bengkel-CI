<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
  $statusMap = [
    'draft' => ['label'=>'Draft','class'=>'bg-slate-100 text-slate-700 border-slate-200'],
    'pending' => ['label'=>'Dikerjakan','class'=>'bg-amber-50 text-amber-800 border-amber-200'],
    'in_progress' => ['label'=>'In Progress','class'=>'bg-blue-50 text-blue-800 border-blue-200'],
    'completed' => ['label'=>'Completed','class'=>'bg-emerald-50 text-emerald-800 border-emerald-200'],
    'invoiced' => ['label'=>'Invoiced','class'=>'bg-indigo-50 text-indigo-800 border-indigo-200'],
    'cancelled' => ['label'=>'Cancelled','class'=>'bg-rose-50 text-rose-800 border-rose-200'],
  ];
?>
<div class="max-w-7xl mx-auto">
  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900">Work Order</h1>
      <p class="text-sm text-slate-500 mt-0.5">Kelola estimasi dan pengerjaan servis kendaraan.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
      <a href="/work-orders/new?quick=1" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        Cek Cepat
      </a>
      <a href="/work-orders/new" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Buat Work Order
      </a>
    </div>
  </div>

  <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="p-4 border-b border-slate-100">
      <form method="get" class="flex flex-col sm:flex-row gap-2">
        <div class="relative flex-1">
          <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          <input name="q" value="<?= esc($q) ?>" placeholder="Cari nomor WO, pelanggan, atau plat nomor..." class="w-full pl-9 pr-3 py-2 rounded-md border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500">
        </div>
        <button class="px-4 py-2 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">Cari</button>
        <?php if ($q !== ''): ?><a href="/work-orders" class="px-4 py-2 rounded-md border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 text-center">Reset</a><?php endif; ?>
      </form>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
          <tr>
            <th class="text-left font-medium px-5 py-3">No. WO</th>
            <th class="text-left font-medium px-4 py-3">Tanggal</th>
            <th class="text-left font-medium px-4 py-3">Pelanggan</th>
            <th class="text-left font-medium px-4 py-3">Kendaraan</th>
            <th class="text-left font-medium px-4 py-3">Status</th>
            <th class="text-right font-medium px-5 py-3">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($rows as $r): $st = $statusMap[$r->status] ?? ['label'=>$r->status,'class'=>'bg-slate-100 text-slate-700 border-slate-200']; ?>
          <tr class="hover:bg-slate-50/60">
            <td class="px-5 py-3 font-medium text-slate-900 whitespace-nowrap"><a href="/work-orders/<?= $r->id ?>" class="hover:text-blue-600"><?= esc($r->wo_number) ?></a></td>
            <td class="px-4 py-3 text-slate-600 whitespace-nowrap"><?= esc($r->work_date) ?></td>
            <td class="px-4 py-3 text-slate-700"><?= esc($r->customer_display_name ?: 'Pelanggan Umum') ?></td>
            <td class="px-4 py-3"><span class="font-medium text-slate-800"><?= esc($r->vehicle_display_plate ?: 'Tanpa kendaraan') ?></span></td>
            <td class="px-4 py-3"><span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border <?= $st['class'] ?>"><?= esc($st['label']) ?></span></td>
            <td class="px-5 py-3 text-right"><a href="/work-orders/<?= $r->id ?>" class="text-sm font-medium text-slate-700 hover:text-blue-600">Detail</a></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($rows)): ?><tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">Belum ada work order.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
