<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="flex justify-between mb-4">
  <form class="flex gap-2"><input name="q" value="<?= esc($q) ?>" class="border rounded px-3 py-2" placeholder="Cari WO/pelanggan/plat"><button class="bg-slate-800 text-white px-4 py-2 rounded">Cari</button></form>
  <a href="/work-orders/new" class="bg-blue-600 text-white px-4 py-2 rounded">Buat WO</a>
</div>
<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm"><thead class="bg-slate-50"><tr><th class="p-2 text-left">No</th><th class="p-2">Tanggal</th><th class="p-2">Pelanggan</th><th class="p-2">Plat</th><th class="p-2">Status</th><th class="p-2">Aksi</th></tr></thead><tbody>
<?php foreach($rows as $r): ?>
<tr class="border-t"><td class="p-2"><a class="text-blue-600" href="/work-orders/<?= $r->id ?>"><?= esc($r->wo_number) ?></a></td><td class="p-2"><?= esc($r->work_date) ?></td><td class="p-2"><?= esc($r->customer_name) ?></td><td class="p-2"><?= esc($r->plate_number) ?></td><td class="p-2"><span class="px-2 py-1 rounded bg-slate-200"><?= esc($r->status) ?></span></td><td class="p-2"><a class="text-blue-600" href="/work-orders/<?= $r->id ?>">Detail</a></td></tr>
<?php endforeach; if(empty($rows)): ?><tr><td colspan="6" class="p-4 text-center text-slate-500">Belum ada WO.</td></tr><?php endif; ?>
</tbody></table></div>
<?= $this->endSection() ?>
