<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="bg-white p-4 rounded shadow mb-4">
  <div class="flex justify-between items-start">
    <div>
      <div class="text-xl font-semibold"><?= esc($wo->wo_number) ?> <span class="text-sm px-2 py-1 bg-slate-200 rounded"><?= esc($wo->status) ?></span></div>
      <div class="text-sm text-slate-600">Pelanggan: <?= esc($wo->customer_name) ?> | Kendaraan: <?= esc($wo->plate_number) ?> <?= esc($wo->brand.' '.$wo->model) ?></div>
      <div class="text-sm text-slate-600">Tanggal: <?= esc($wo->work_date) ?></div>
    </div>
    <div class="flex gap-2">
      <?php if (in_array($wo->status,['draft','pending'])): ?><a href="/work-orders/<?= $wo->id ?>/edit" class="px-3 py-2 border rounded">Edit</a><?php endif; ?>
    </div>
  </div>
  <div class="mt-4 flex gap-2">
    <?php if ($wo->status==='draft'): ?>
      <form method="post" action="/work-orders/<?= $wo->id ?>/status"><?= csrf_field() ?><input type="hidden" name="status" value="pending"><button class="bg-amber-600 text-white px-3 py-2 rounded">Mulai/Pending</button></form>
      <form method="post" action="/work-orders/<?= $wo->id ?>/status" onsubmit="return confirm('Batalkan WO?')"><?= csrf_field() ?><input type="hidden" name="status" value="cancelled"><button class="bg-red-600 text-white px-3 py-2 rounded">Batalkan</button></form>
    <?php endif; ?>
    <?php if ($wo->status==='pending'): ?>
      <form method="post" action="/work-orders/<?= $wo->id ?>/status"><?= csrf_field() ?><input type="hidden" name="status" value="completed"><button class="bg-green-600 text-white px-3 py-2 rounded">Selesai</button></form>
    <?php endif; ?>
    <?php if ($wo->status==='completed' && ! $invoice): ?>
      <form method="post" action="/invoices"><?= csrf_field() ?><input type="hidden" name="work_order_id" value="<?= $wo->id ?>"><input type="hidden" name="request_token" value="<?= bin2hex(random_bytes(16)) ?>"><button class="bg-blue-600 text-white px-3 py-2 rounded">Buat Invoice</button></form>
    <?php endif; ?>
    <?php if ($invoice): ?><a class="bg-blue-600 text-white px-3 py-2 rounded" href="/invoices/<?= $invoice->id ?>">Lihat Invoice</a><?php endif; ?>
  </div>
</div>
<div class="grid md:grid-cols-2 gap-4">
  <div class="bg-white p-4 rounded shadow"><h3 class="font-semibold mb-2">Jasa</h3><table class="w-full text-sm"><thead><tr class="border-b"><th class="text-left">Nama</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead><tbody>
  <?php $t=0; foreach($services as $s): $t+=(float)$s->subtotal; ?><tr class="border-b"><td><?= esc($s->service_name) ?></td><td class="text-center"><?= esc($s->qty) ?></td><td class="text-right">Rp <?= number_format((float)$s->price,0,',','.') ?></td><td class="text-right">Rp <?= number_format((float)$s->subtotal,0,',','.') ?></td></tr><?php endforeach; ?></tbody></table></div>
  <div class="bg-white p-4 rounded shadow"><h3 class="font-semibold mb-2">Sparepart</h3><table class="w-full text-sm"><thead><tr class="border-b"><th class="text-left">Nama</th><th>Qty</th><th>Issued</th><th>Aksi</th></tr></thead><tbody>
  <?php foreach($parts as $p): $t+=(float)$p->subtotal; ?><tr class="border-b"><td><?= esc($p->part_name) ?><div class="text-xs text-slate-500">Stok: <?= esc($p->current_stock ?? '-') ?> | Rp <?= number_format((float)$p->price,0,',','.') ?></div></td><td class="text-center"><?= esc($p->qty) ?></td><td class="text-center"><?= esc($p->qty_issued) ?></td><td>
    <?php if (in_array($wo->status,['draft','pending']) && (int)$p->qty_issued < (int)$p->qty && $p->part_id): ?>
      <form method="post" action="/work-orders/parts/<?= $p->id ?>/issue" class="flex gap-1"><?= csrf_field() ?><input type="number" name="qty" min="1" max="<?= (int)$p->qty-(int)$p->qty_issued ?>" value="<?= (int)$p->qty-(int)$p->qty_issued ?>" class="border w-20 p-1"><button class="bg-slate-800 text-white px-2 rounded text-xs">Keluarkan</button></form>
    <?php endif; ?>
  </td></tr><?php endforeach; ?></tbody></table><div class="mt-3 font-semibold text-right">Total estimasi: Rp <?= number_format($t,0,',','.') ?></div></div>
</div>
<?= $this->endSection() ?>
