<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="grid md:grid-cols-3 gap-4 mb-6">
  <div class="bg-white rounded shadow p-4"><div class="text-sm text-slate-500">Penjualan Hari Ini (diinvoice)</div><div class="text-2xl font-bold">Rp <?= number_format((float)$salesToday,0,',','.') ?></div></div>
  <div class="bg-white rounded shadow p-4"><div class="text-sm text-slate-500">Total Tagihan Belum Lunas</div><div class="text-2xl font-bold">Rp <?= number_format((float)$unpaid,0,',','.') ?></div></div>
  <div class="bg-white rounded shadow p-4"><div class="text-sm text-slate-500">Part Stok Minimum</div><div class="text-2xl font-bold"><?= count($lowStock) ?></div></div>
</div>
<div class="grid md:grid-cols-2 gap-4">
  <div class="bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">Invoice Terbaru</h2>
    <table class="w-full text-sm"><thead><tr class="text-left border-b"><th>No</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead><tbody>
    <?php foreach($recentInvoices as $inv): ?>
      <tr class="border-b"><td><a class="text-blue-600" href="/invoices/<?= esc($inv->id) ?>"><?= esc($inv->invoice_number) ?></a></td><td><?= esc($inv->invoice_date) ?></td><td>Rp <?= number_format((float)$inv->total,0,',','.') ?></td><td><?= esc($inv->status) ?></td></tr>
    <?php endforeach; if(empty($recentInvoices)): ?><tr><td colspan="4" class="py-2 text-slate-500">Belum ada data.</td></tr><?php endif; ?>
    </tbody></table>
  </div>
  <div class="bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">Stok Minimum</h2>
    <table class="w-full text-sm"><thead><tr class="text-left border-b"><th>Part</th><th>Stok</th><th>Min</th></tr></thead><tbody>
    <?php foreach($lowStock as $p): ?>
      <tr class="border-b"><td><?= esc($p->name) ?></td><td><?= esc($p->stock_qty) ?></td><td><?= esc($p->min_stock) ?></td></tr>
    <?php endforeach; if(empty($lowStock)): ?><tr><td colspan="3" class="py-2 text-slate-500">Aman.</td></tr><?php endif; ?>
    </tbody></table>
  </div>
</div>
<?= $this->endSection() ?>
