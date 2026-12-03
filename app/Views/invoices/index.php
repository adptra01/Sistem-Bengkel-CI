<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="flex justify-between mb-4"><h1 class="text-xl font-semibold">Invoice</h1><a href="/invoices/new" class="bg-blue-600 text-white px-4 py-2 rounded">Buat Invoice</a></div>
<div class="bg-white rounded shadow overflow-x-auto"><table class="w-full text-sm"><thead class="bg-slate-50"><tr><th class="p-2 text-left">No</th><th>Tanggal</th><th>Pelanggan</th><th>Total</th><th>Dibayar</th><th>Status</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr class="border-t"><td class="p-2"><a class="text-blue-600" href="/invoices/<?= $r->id ?>"><?= esc($r->invoice_number) ?></a></td><td class="p-2"><?= esc($r->invoice_date) ?></td><td class="p-2"><?= esc($r->customer_name) ?></td><td class="p-2">Rp <?= number_format((float)$r->total,0,',','.') ?></td><td class="p-2">Rp <?= number_format((float)$r->paid_amount,0,',','.') ?></td><td class="p-2"><?= esc($r->status) ?></td></tr><?php endforeach; if(empty($rows)): ?><tr><td colspan="6" class="p-4 text-center text-slate-500">Belum ada invoice.</td></tr><?php endif; ?></tbody></table></div>
<?= $this->endSection() ?>
