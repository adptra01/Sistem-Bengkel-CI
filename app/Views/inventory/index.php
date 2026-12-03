<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
  <div>
    <h1 class="text-xl font-semibold">Inventori</h1>
    <p class="text-sm text-slate-500">Daftar stok sparepart saat ini.</p>
  </div>
  <div class="flex gap-2">
    <a href="/inventory/in" class="px-3 py-2 rounded bg-blue-600 text-white text-sm">Stok Masuk</a> <a href="/inventory/export" class="bg-emerald-600 text-white px-4 py-2 rounded text-sm">Export CSV</a>
    <?php if (function_exists('auth') && auth()->user() && auth()->user()->inGroup('owner')): ?>
      <a href="/inventory/adjust" class="px-3 py-2 rounded bg-amber-600 text-white text-sm">Penyesuaian</a>
    <?php endif; ?>
    <a href="/inventory/history" class="px-3 py-2 rounded bg-slate-700 text-white text-sm">Riwayat</a>
  </div>
</div>

<form method="get" class="mb-4 flex gap-2">
  <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari nama / SKU..." class="border rounded px-3 py-2 w-full md:w-80">
  <button class="px-3 py-2 rounded bg-slate-800 text-white text-sm">Cari</button>
  <?php if (! empty($q)): ?><a href="/inventory" class="px-3 py-2 rounded border text-sm">Reset</a><?php endif; ?>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
  <table class="w-full text-sm">
    <thead>
      <tr class="text-left border-b bg-slate-50">
        <th class="p-3">Nama</th>
        <th class="p-3">SKU</th>
        <th class="p-3">Stok</th>
        <th class="p-3">Min. Stok</th>
        <th class="p-3">Harga Jual</th>
        <th class="p-3">Status</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($parts as $part): ?>
        <?php $low = (int) $part->stock_qty <= (int) $part->min_stock; ?>
        <tr class="border-b <?= $low ? 'bg-red-50' : '' ?>">
          <td class="p-3 font-medium"><?= esc($part->name) ?></td>
          <td class="p-3"><?= esc($part->sku ?? '-') ?></td>
          <td class="p-3 <?= $low ? 'text-red-700 font-semibold' : '' ?>"><?= esc((string) $part->stock_qty) ?></td>
          <td class="p-3"><?= esc((string) $part->min_stock) ?></td>
          <td class="p-3">Rp <?= number_format((float) $part->sell_price, 0, ',', '.') ?></td>
          <td class="p-3">
            <?php if ($low): ?>
              <span class="inline-block px-2 py-1 text-xs rounded bg-red-100 text-red-700">Stok Minimum</span>
            <?php else: ?>
              <span class="inline-block px-2 py-1 text-xs rounded bg-green-100 text-green-700">Aman</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($parts)): ?>
        <tr><td colspan="6" class="p-4 text-slate-500">Tidak ada data sparepart.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<div class="mt-4">
  <?= $pager->links('default', 'default_full') ?>
</div>
<?= $this->endSection() ?>
