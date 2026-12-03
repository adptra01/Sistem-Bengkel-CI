<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="bg-white p-4 rounded shadow mb-4">
  <div class="flex justify-between"><div><div class="text-xl font-semibold"><?= esc($inv->invoice_number) ?></div><div class="text-sm text-slate-600">Pelanggan: <?= esc($inv->customer_name) ?> | Kendaraan: <?= esc($inv->plate_number) ?></div><div class="text-sm">Status: <span class="px-2 py-1 bg-slate-200 rounded"><?= esc($inv->status) ?></span></div></div><div class="text-right"><div>Total: Rp <?= number_format((float)$inv->total,0,',','.') ?></div><div>Dibayar: Rp <?= number_format((float)$inv->paid_amount,0,',','.') ?></div><div>Sisa: Rp <?= number_format((float)$inv->total-(float)$inv->paid_amount,0,',','.') ?></div><a href="/invoices/<?= $inv->id ?>/print" target="_blank" class="inline-block mt-2 bg-slate-800 text-white px-3 py-2 rounded text-sm">Cetak PDF</a></div></div>
</div>
<div class="grid md:grid-cols-2 gap-4">
  <div class="bg-white p-4 rounded shadow"><h3 class="font-semibold mb-2">Item</h3><table class="w-full text-sm"><thead><tr class="border-b"><th class="text-left">Nama</th><th>Tipe</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead><tbody>
  <?php foreach($items as $it): ?><tr class="border-b"><td><?= esc($it->name) ?></td><td><?= esc($it->item_type) ?></td><td class="text-center"><?= esc($it->qty) ?></td><td class="text-right">Rp <?= number_format((float)$it->price,0,',','.') ?></td><td class="text-right">Rp <?= number_format((float)$it->subtotal,0,',','.') ?></td></tr><?php endforeach; ?></tbody></table></div>
  <div class="bg-white p-4 rounded shadow"><h3 class="font-semibold mb-2">Pembayaran</h3>
    <?php if ($inv->status !== 'paid'): ?>
    <form method="post" action="/invoices/<?= $inv->id ?>/pay" class="mb-4 space-y-2"><?= csrf_field() ?><input type="hidden" name="request_token" value="<?= bin2hex(random_bytes(16)) ?>">
      <input type="number" step="0.01" name="amount" value="<?= esc((float)$inv->total-(float)$inv->paid_amount) ?>" class="border rounded w-full p-2" required>
      <select name="method" class="border rounded w-full p-2"><option value="cash">Cash</option><option value="debit">Debit</option></select>
      <button class="bg-green-600 text-white px-4 py-2 rounded">Simpan Pembayaran</button>
    </form>
    <?php endif; ?>
    <table class="w-full text-sm"><thead><tr class="border-b"><th>Tanggal</th><th>Metode</th><th>Jumlah</th></tr></thead><tbody><?php foreach($payments as $p): ?><tr class="border-b"><td><?= esc($p->payment_date) ?></td><td><?= esc($p->method) ?></td><td class="text-right">Rp <?= number_format((float)$p->amount,0,',','.') ?></td></tr><?php endforeach; if(empty($payments)): ?><tr><td colspan="3" class="py-2 text-slate-500">Belum ada pembayaran.</td></tr><?php endif; ?></tbody></table>
  </div>
</div>
<?= $this->endSection() ?>
