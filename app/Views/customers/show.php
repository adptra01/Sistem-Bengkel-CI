<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
  $fmt = fn($n) => 'Rp ' . number_format((float)$n, 0, ',', '.');
  $woStatus = [
    'draft' => ['label'=>'Draft','class'=>'bg-slate-100 text-slate-700'],
    'pending' => ['label'=>'Pending','class'=>'bg-amber-100 text-amber-800'],
    'in_progress' => ['label'=>'Dikerjakan','class'=>'bg-blue-100 text-blue-800'],
    'completed' => ['label'=>'Selesai','class'=>'bg-emerald-100 text-emerald-800'],
    'invoiced' => ['label'=>'Invoiced','class'=>'bg-indigo-100 text-indigo-800'],
    'cancelled' => ['label'=>'Batal','class'=>'bg-rose-100 text-rose-800'],
  ];
  $initials = strtoupper(mb_substr($customer->name, 0, 1));
?>
<div class="max-w-6xl mx-auto space-y-6" x-data="{ sel: 'all' }">
  <div class="flex items-center gap-3">
    <a aria-label="Kembali" href="/customers" class="p-2 rounded-md border border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
    </a>
    <div class="text-sm text-slate-500">Pelanggan</div>
  </div>

  <!-- Profile -->
  <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
    <div class="flex flex-col sm:flex-row sm:items-start gap-5">
      <div class="w-14 h-14 rounded-full bg-slate-900 text-white font-bold text-xl grid place-items-center shrink-0"><?= esc($initials) ?></div>
      <div class="flex-1 min-w-0">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900"><?= esc($customer->name) ?></h1>
        <div class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-slate-500">
          <span class="inline-flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            <?= esc($customer->phone ?: 'Belum ada nomor HP') ?>
          </span>
          <span class="inline-flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            Terdaftar <?= esc(date('d M Y', strtotime($customer->created_at ?? 'now'))) ?>
          </span>
        </div>
      </div>
      <div class="flex gap-2">
        <a href="/customers/<?= $customer->id ?>/edit" class="inline-flex items-center gap-2 px-4 py-2 rounded-md border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50">Edit Profil</a>
        <a href="/vehicles/new" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">+ Tambah Kendaraan</a>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6 pt-6 border-t border-slate-100">
      <div><div class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Kunjungan</div><div class="mt-1 text-2xl font-bold text-slate-900 tabular-nums"><?= count($history) ?></div></div>
      <div><div class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Belanja</div><div class="mt-1 text-2xl font-bold text-slate-900 tabular-nums"><?= $fmt($totalSpent) ?></div></div>
      <div><div class="text-xs font-medium uppercase tracking-wide text-slate-400">Kendaraan</div><div class="mt-1 text-2xl font-bold text-slate-900 tabular-nums"><?= count($vehicles) ?></div></div>
    </div>
  </div>

  <!-- Vehicles -->
  <div>
    <div class="flex items-center justify-between mb-3">
      <h2 class="text-lg font-semibold text-slate-900">Kendaraan</h2>
      <button type="button" @click="sel='all'" class="text-sm font-medium text-slate-500 hover:text-slate-900" x-show="sel !== 'all'">Tampilkan semua</button>
    </div>
    <?php if (empty($vehicles)): ?>
      <div class="bg-white rounded-xl border border-dashed border-slate-300 p-8 text-center text-slate-500 text-sm">Belum ada kendaraan terdaftar.</div>
    <?php else: ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($vehicles as $v): ?>
        <button type="button" @click="sel = '<?= esc($v->plate_number, 'js') ?>'" class="text-left bg-white rounded-xl border p-4 transition hover:shadow-sm" :class="sel === '<?= esc($v->plate_number, 'js') ?>' ? 'border-slate-900 ring-1 ring-slate-900' : 'border-slate-200'">
          <div class="inline-flex items-center justify-center px-3 py-1.5 rounded-md bg-slate-900 text-white font-bold tracking-wider text-sm"><?= esc($v->plate_number) ?></div>
          <div class="mt-3 font-semibold text-slate-900"><?= esc(trim(($v->brand ?? '').' '.($v->model ?? ''))) ?: 'Kendaraan' ?></div>
          <div class="text-sm text-slate-500 mt-0.5">Klik untuk filter riwayat</div>
        </button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- History -->
  <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
      <h2 class="font-semibold text-slate-900">Riwayat Servis</h2>
      <span class="text-sm text-slate-500" x-show="sel !== 'all'">Filter: <span class="font-medium text-slate-800" x-text="sel"></span></span>
    </div>
    <div class="divide-y divide-slate-100">
      <?php foreach ($history as $h): $st = $woStatus[$h->status] ?? ['label'=>$h->status,'class'=>'bg-slate-100 text-slate-700']; ?>
      <div class="px-5 py-4 hover:bg-slate-50/60" x-show="sel === 'all' || sel === '<?= esc($h->plate_number, 'js') ?>'">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
          <div class="flex gap-3">
            <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-600 grid place-items-center shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
            </div>
            <div class="min-w-0">
              <div class="flex items-center gap-2 flex-wrap">
                <a href="/work-orders/<?= $h->id ?>" class="font-semibold text-slate-900 hover:text-blue-600"><?= esc($h->wo_number) ?></a>
                <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium <?= $st['class'] ?>"><?= esc($st['label']) ?></span>
              </div>
              <div class="text-sm text-slate-500 mt-0.5"><?= esc($h->work_date) ?> · <span class="font-medium text-slate-700"><?= esc($h->plate_number ?: '-') ?></span> <?= esc(trim(($h->brand ?? '').' '.($h->model ?? ''))) ?></div>
              <?php if ($h->notes): ?><div class="text-sm text-slate-500 mt-1 line-clamp-2"><?= esc($h->notes) ?></div><?php endif; ?>
            </div>
          </div>
          <div class="sm:text-right shrink-0">
            <?php if ($h->invoice_id): ?>
              <div class="font-semibold text-slate-900 tabular-nums"><?= $fmt($h->invoice_total) ?></div>
              <a href="/invoices/<?= $h->invoice_id ?>" class="text-xs font-medium text-blue-600 hover:text-blue-700"><?= esc($h->invoice_number) ?></a>
            <?php else: ?>
              <span class="text-xs text-slate-400">Belum ada invoice</span>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (empty($history)): ?><div class="px-5 py-12 text-center text-slate-500 text-sm">Belum ada riwayat servis.</div><?php endif; ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
