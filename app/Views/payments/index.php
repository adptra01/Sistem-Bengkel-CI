<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $fmt = fn($n) => 'Rp ' . number_format((float)$n, 0, ',', '.'); ?>
<div class="max-w-6xl mx-auto">
  <div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Daftar Pembayaran</h1>
    <p class="text-sm text-slate-500 mt-0.5">Riwayat pembayaran invoice.</p>
  </div>
  <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600"><tr>
          <th class="text-left font-medium px-5 py-3">Tanggal</th>
          <th class="text-left font-medium px-4 py-3">No. Invoice</th>
          <th class="text-left font-medium px-4 py-3">Metode</th>
          <th class="text-right font-medium px-4 py-3">Jumlah</th>
          <th class="text-left font-medium px-5 py-3">Catatan</th>
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
        <?php foreach ($payments as $payment): $date = $payment->payment_date ?: $payment->created_at; ?>
          <tr class="hover:bg-slate-50/60">
            <td class="px-5 py-3 whitespace-nowrap text-slate-600"><?= esc($date ? date('d-m-Y H:i', strtotime($date)) : '-') ?></td>
            <td class="px-4 py-3"><?php if (! empty($payment->invoice_id)): ?><a class="font-medium text-slate-800 hover:text-blue-600" href="/invoices/<?= esc((string) $payment->invoice_id) ?>"><?= esc($payment->invoice_number ?? ('#' . $payment->invoice_id)) ?></a><?php else: ?>-<?php endif; ?></td>
            <td class="px-4 py-3"><span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 capitalize"><?= esc(ucfirst((string) $payment->method)) ?></span></td>
            <td class="px-4 py-3 text-right font-medium tabular-nums"><?= $fmt($payment->amount) ?></td>
            <td class="px-5 py-3 text-slate-500"><?= esc($payment->note ?? '-') ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($payments)): ?><tr><td colspan="5" class="px-5 py-12 text-center text-slate-500">Belum ada pembayaran.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
