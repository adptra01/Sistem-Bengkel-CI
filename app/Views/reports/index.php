<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<form method="get" action="/reports" class="bg-white rounded shadow p-4 mb-6 flex flex-wrap gap-3 items-end">
  <div>
    <label class="block text-sm text-slate-600 mb-1">Dari Tanggal</label>
    <input type="date" name="start_date" value="<?= esc($startDate) ?>" class="border rounded px-3 py-2">
  </div>
  <div>
    <label class="block text-sm text-slate-600 mb-1">Sampai Tanggal</label>
    <input type="date" name="end_date" value="<?= esc($endDate) ?>" class="border rounded px-3 py-2">
  </div>
  <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded hover:bg-slate-700">Filter</button>
</form>

<div class="grid md:grid-cols-4 gap-4 mb-6">
  <div class="bg-white rounded shadow p-4">
    <div class="text-sm text-slate-500">Total Penjualan</div>
    <div class="text-2xl font-bold">Rp <?= number_format((float) $totalSales, 0, ',', '.') ?></div>
  </div>
  <div class="bg-white rounded shadow p-4">
    <div class="text-sm text-slate-500">Total Dibayar</div>
    <div class="text-2xl font-bold">Rp <?= number_format((float) $totalPaid, 0, ',', '.') ?></div>
  </div>
  <div class="bg-white rounded shadow p-4">
    <div class="text-sm text-slate-500">Belum Dibayar</div>
    <div class="text-2xl font-bold">Rp <?= number_format((float) $unpaid, 0, ',', '.') ?></div>
  </div>
  <div class="bg-white rounded shadow p-4">
    <div class="text-sm text-slate-500">Jumlah Invoice</div>
    <div class="text-2xl font-bold"><?= esc((string) $invoiceCount) ?></div>
  </div>
</div>

<div class="grid md:grid-cols-2 gap-4 mb-6">
  <div class="bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">Part Terlaris</h2>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="text-left border-b">
            <th class="py-2">Part</th>
            <th class="py-2">Qty Terjual</th>
            <th class="py-2">Pendapatan</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($topParts as $part): ?>
          <tr class="border-b">
            <td class="py-2"><?= esc($part->name) ?></td>
            <td class="py-2"><?= esc((string) (float) $part->qty_sold) ?></td>
            <td class="py-2">Rp <?= number_format((float) $part->revenue, 0, ',', '.') ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($topParts)): ?>
          <tr><td colspan="3" class="py-2 text-slate-500">Belum ada data.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">Stok Minimum</h2>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="text-left border-b">
            <th class="py-2">Part</th>
            <th class="py-2">SKU</th>
            <th class="py-2">Stok</th>
            <th class="py-2">Min</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($lowStockParts as $part): ?>
          <tr class="border-b">
            <td class="py-2"><?= esc($part->name) ?></td>
            <td class="py-2"><?= esc($part->sku ?? '-') ?></td>
            <td class="py-2"><?= esc((string) $part->stock_qty) ?></td>
            <td class="py-2"><?= esc((string) $part->min_stock) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($lowStockParts)): ?>
          <tr><td colspan="4" class="py-2 text-slate-500">Aman.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="bg-white rounded shadow p-4">
  <h2 class="font-semibold mb-3">Invoice Terbaru</h2>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead>
        <tr class="text-left border-b">
          <th class="py-2">No Invoice</th>
          <th class="py-2">Tanggal</th>
          <th class="py-2">Pelanggan</th>
          <th class="py-2">Total</th>
          <th class="py-2">Dibayar</th>
          <th class="py-2">Status</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($recentInvoices as $inv): ?>
        <tr class="border-b">
          <td class="py-2"><a class="text-blue-600 hover:underline" href="/invoices/<?= esc((string) $inv->id) ?>"><?= esc($inv->invoice_number ?? '-') ?></a></td>
          <td class="py-2"><?= esc($inv->invoice_date ?? '-') ?></td>
          <td class="py-2"><?= esc($inv->customer_name ?? '-') ?></td>
          <td class="py-2">Rp <?= number_format((float) $inv->total, 0, ',', '.') ?></td>
          <td class="py-2">Rp <?= number_format((float) $inv->paid_amount, 0, ',', '.') ?></td>
          <td class="py-2"><?= esc($inv->status ?? '-') ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($recentInvoices)): ?>
        <tr><td colspan="6" class="py-2 text-slate-500">Belum ada data.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
