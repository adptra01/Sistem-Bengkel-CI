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
  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900">Kasir / Invoice</h1>
      <p class="text-sm text-slate-500 mt-0.5">Daftar tagihan servis dan penjualan sparepart.</p>
    </div>
    <a href="/invoices/new" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
      Buat Invoice
    </a>
  </div>
  <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
          <tr>
            <th class="text-left font-medium px-5 py-3">No. Invoice</th>
            <th class="text-left font-medium px-4 py-3">Tanggal</th>
            <th class="text-left font-medium px-4 py-3">Pelanggan</th>
            <th class="text-right font-medium px-4 py-3">Total</th>
            <th class="text-right font-medium px-4 py-3">Dibayar</th>
            <th class="text-left font-medium px-4 py-3">Status</th>
            <th class="text-right font-medium px-5 py-3">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($rows as $r): $st = $statusMap[$r->status] ?? ['label'=>ucfirst($r->status),'class'=>'bg-slate-100 text-slate-600 border-slate-200']; ?>
          <tr class="hover:bg-slate-50/60">
            <td class="px-5 py-3 font-medium text-slate-900 whitespace-nowrap"><a href="/invoices/<?= $r->id ?>" class="hover:text-blue-600"><?= esc($r->invoice_number) ?></a></td>
            <td class="px-4 py-3 text-slate-600 whitespace-nowrap"><?= esc($r->invoice_date) ?></td>
            <td class="px-4 py-3 text-slate-700"><?= esc($r->customer_display_name ?: 'Pelanggan Umum') ?></td>
            <td class="px-4 py-3 text-right font-medium tabular-nums"><?= $fmt($r->total) ?></td>
            <td class="px-4 py-3 text-right tabular-nums text-slate-600"><?= $fmt($r->paid_amount) ?></td>
            <td class="px-4 py-3"><span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border <?= $st['class'] ?>"><?= esc($st['label']) ?></span></td>
            <td class="px-5 py-3 text-right"><a href="/invoices/<?= $r->id ?>" class="text-sm font-medium text-slate-700 hover:text-blue-600">Detail</a></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($rows)): ?><tr><td colspan="7" class="px-5 py-12 text-center text-slate-500">Belum ada invoice.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
