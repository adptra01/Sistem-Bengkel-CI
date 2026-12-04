<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
  $fmt = fn($n) => 'Rp ' . number_format((float)$n, 0, ',', '.');
  $statusMap = [
    'draft' => ['label'=>'Draft','class'=>'bg-slate-100 text-slate-700 border-slate-200'],
    'pending' => ['label'=>'Dikerjakan','class'=>'bg-amber-50 text-amber-800 border-amber-200'],
    'in_progress' => ['label'=>'Dikerjakan','class'=>'bg-blue-50 text-blue-800 border-blue-200'],
    'completed' => ['label'=>'Selesai','class'=>'bg-emerald-50 text-emerald-800 border-emerald-200'],
    'invoiced' => ['label'=>'Invoiced','class'=>'bg-indigo-50 text-indigo-800 border-indigo-200'],
    'cancelled' => ['label'=>'Dibatalkan','class'=>'bg-rose-50 text-rose-800 border-rose-200'],
  ];
  $st = $statusMap[$wo->status] ?? ['label'=>$wo->status,'class'=>'bg-slate-100 text-slate-700 border-slate-200'];
  $steps = ['draft'=>'Draft','pending'=>'Dikerjakan','completed'=>'Selesai','invoiced'=>'Invoice'];
  $order = array_keys($steps);
  $cur = array_search($wo->status, $order, true);
  if ($cur === false) $cur = -1;
  $svcTotal = 0; foreach ($services as $s) $svcTotal += (float)$s->subtotal;
  $partTotal = 0; foreach ($parts as $p) $partTotal += (float)$p->subtotal;
  $grand = $svcTotal + $partTotal;
  $customerLabel = $wo->customer_display_name ?: 'Pelanggan Umum';
  $vehicleLabel = $wo->vehicle_display_plate ?: 'Tanpa kendaraan';
?>
<div class="max-w-7xl mx-auto space-y-6">
  <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
    <div class="flex items-start gap-3">
      <a aria-label="Kembali" href="/work-orders" class="mt-0.5 p-2 rounded-md border border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
      </a>
      <div>
        <div class="flex items-center gap-2 flex-wrap">
          <h1 class="text-2xl font-bold tracking-tight text-slate-900"><?= esc($wo->wo_number) ?></h1>
          <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border <?= $st['class'] ?>"><?= esc($st['label']) ?></span>
        </div>
        <div class="mt-1 text-sm text-slate-500">
          <?= esc($customerLabel) ?> · <span class="font-medium text-slate-700"><?= esc($vehicleLabel) ?></span>
          <?= esc(trim(($wo->brand ?? '').' '.($wo->model ?? ''))) ?> · <?= esc($wo->work_date) ?>
        </div>
      </div>
    </div>

    <div class="flex flex-wrap items-center gap-2">
      <?php if (in_array($wo->status, ['draft','pending'], true)): ?>
        <a href="/work-orders/<?= $wo->id ?>/edit" class="inline-flex items-center px-4 py-2 rounded-md border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50">Edit</a>
        <form method="post" action="/work-orders/<?= $wo->id ?>/complete" onsubmit="return confirm('Selesaikan WO dan buat invoice? Stok sparepart akan dikeluarkan.');">
          <?= csrf_field() ?>
          <input type="hidden" name="request_token" value="<?= esc(bin2hex(random_bytes(16))) ?>">
          <button class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            Selesai &amp; Buat Invoice
          </button>
        </form>
        <form method="post" action="/work-orders/<?= $wo->id ?>/status" onsubmit="return confirm('Batalkan WO ini?')">
          <?= csrf_field() ?>
          <input type="hidden" name="status" value="cancelled">
          <button class="inline-flex items-center px-4 py-2 rounded-md border border-rose-200 bg-rose-50 text-rose-700 text-sm font-medium hover:bg-rose-100">Batalkan</button>
        </form>
      <?php elseif ($wo->status === 'completed' && ! $invoice): ?>
        <form method="post" action="/invoices">
          <?= csrf_field() ?>
          <input type="hidden" name="work_order_id" value="<?= $wo->id ?>">
          <input type="hidden" name="request_token" value="<?= esc(bin2hex(random_bytes(16))) ?>">
          <button class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800">Buat Invoice</button>
        </form>
      <?php endif; ?>
      <?php if ($invoice): ?>
        <a href="/invoices/<?= $invoice->id ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">Lihat Invoice</a>
      <?php endif; ?>
    </div>
  </div>

  <!-- Stepper sederhana -->
  <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4">
    <div class="flex items-center gap-2 overflow-x-auto">
      <?php $i = 0; foreach ($steps as $key => $label): $done = $i < $cur; $active = $i === $cur; ?>
        <div class="flex items-center gap-2 shrink-0">
          <div class="flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium <?= $active ? 'bg-slate-900 text-white' : ($done ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500') ?>">
            <span class="w-5 h-5 rounded-full grid place-items-center text-[11px] <?= $active ? 'bg-white/20' : ($done ? 'bg-emerald-200' : 'bg-slate-200') ?>"><?= $done ? '✓' : $i + 1 ?></span>
            <?= esc($label) ?>
          </div>
          <?php if ($i < count($steps) - 1): ?><div class="w-6 h-px bg-slate-200"></div><?php endif; ?>
        </div>
      <?php $i++; endforeach; ?>
      <?php if ($wo->status === 'cancelled'): ?>
        <span class="ml-2 inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-rose-100 text-rose-800">Dibatalkan</span>
      <?php endif; ?>
    </div>
    <p class="text-xs text-slate-500 mt-3">Alur cepat: isi item → simpan → klik <span class="font-medium text-slate-700">Selesai &amp; Buat Invoice</span>. Stok otomatis dikeluarkan saat invoice.</p>
  </div>

  <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="xl:col-span-2 space-y-6">
      <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
          <h2 class="font-semibold text-slate-900">Jasa Servis</h2>
          <span class="text-sm text-slate-500 tabular-nums"><?= $fmt($svcTotal) ?></span>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600"><tr><th class="text-left font-medium px-5 py-3">Nama Jasa</th><th class="text-right font-medium px-4 py-3">Qty</th><th class="text-right font-medium px-4 py-3">Harga</th><th class="text-right font-medium px-5 py-3">Subtotal</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
              <?php foreach ($services as $s): ?>
              <tr><td class="px-5 py-3 text-slate-800"><?= esc($s->service_name) ?></td><td class="px-4 py-3 text-right tabular-nums"><?= esc($s->qty) ?></td><td class="px-4 py-3 text-right tabular-nums"><?= $fmt($s->price) ?></td><td class="px-5 py-3 text-right font-medium tabular-nums"><?= $fmt($s->subtotal) ?></td></tr>
              <?php endforeach; ?>
              <?php if (empty($services)): ?><tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Tidak ada jasa.</td></tr><?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
          <h2 class="font-semibold text-slate-900">Sparepart</h2>
          <span class="text-sm text-slate-500 tabular-nums"><?= $fmt($partTotal) ?></span>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600"><tr><th class="text-left font-medium px-5 py-3">Part</th><th class="text-right font-medium px-4 py-3">Qty</th><th class="text-left font-medium px-4 py-3">Status Stok</th><th class="text-right font-medium px-5 py-3">Subtotal</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
              <?php foreach ($parts as $p): $issued = (int)$p->qty_issued >= (int)$p->qty; ?>
              <tr>
                <td class="px-5 py-3">
                  <div class="font-medium text-slate-800"><?= esc($p->part_name) ?></div>
                  <div class="text-xs text-slate-500">Stok saat ini: <span class="tabular-nums"><?= esc($p->current_stock ?? '-') ?></span> · <?= $fmt($p->price) ?>/unit</div>
                </td>
                <td class="px-4 py-3 text-right tabular-nums"><?= esc($p->qty) ?></td>
                <td class="px-4 py-3">
                  <?php if ($issued): ?>
                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Sudah keluar</span>
                  <?php elseif ($wo->status === 'invoiced'): ?>
                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">Tercatat</span>
                  <?php else: ?>
                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">Keluar saat invoice</span>
                  <?php endif; ?>
                </td>
                <td class="px-5 py-3 text-right font-medium tabular-nums"><?= $fmt($p->subtotal) ?></td>
              </tr>
              <?php endforeach; ?>
              <?php if (empty($parts)): ?><tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Tidak ada sparepart.</td></tr><?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="space-y-6">
      <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
        <h2 class="font-semibold text-slate-900 mb-4">Ringkasan</h2>
        <dl class="space-y-3 text-sm">
          <div class="flex justify-between"><dt class="text-slate-500">Subtotal Jasa</dt><dd class="font-medium tabular-nums text-slate-800"><?= $fmt($svcTotal) ?></dd></div>
          <div class="flex justify-between"><dt class="text-slate-500">Subtotal Sparepart</dt><dd class="font-medium tabular-nums text-slate-800"><?= $fmt($partTotal) ?></dd></div>
          <div class="pt-3 border-t border-slate-200 flex justify-between items-end"><dt class="font-semibold text-slate-700">Total</dt><dd class="text-2xl font-bold tabular-nums text-slate-900"><?= $fmt($grand) ?></dd></div>
        </dl>
      </div>

      <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
        <h2 class="font-semibold text-slate-900 mb-3">Pelanggan</h2>
        <div class="text-sm text-slate-700 font-medium"><?= esc($customerLabel) ?></div>
        <div class="text-sm text-slate-500 mt-0.5"><?= esc($vehicleLabel) ?></div>
        <?php if (! $wo->customer_id && ! $wo->vehicle_id): ?>
          <div class="mt-3 rounded-lg bg-slate-50 border border-slate-200 px-3 py-2 text-xs text-slate-500">Walk-in / cek cepat tanpa data master.</div>
        <?php endif; ?>
      </div>

      <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
        <h2 class="font-semibold text-slate-900 mb-3">Catatan</h2>
        <p class="text-sm text-slate-600 whitespace-pre-line"><?= esc($wo->notes ?: 'Tidak ada catatan.') ?></p>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
