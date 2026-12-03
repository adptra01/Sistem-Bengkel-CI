<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="bg-white rounded shadow p-4 max-w-xl">
  <h1 class="text-xl font-semibold mb-4"><?= esc($title) ?></h1>
  <form method="post" action="<?= esc($action) ?>" class="space-y-4">
    <?= csrf_field() ?>
    <div>
      <label class="block text-sm font-medium mb-1">Nama <span class="text-red-600">*</span></label>
      <input type="text" name="name" value="<?= esc(old('name', $part->name ?? '')) ?>" class="border rounded px-3 py-2 w-full" required>
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">Harga Jual <span class="text-red-600">*</span></label>
      <input type="number" step="0.01" min="0" name="sell_price" value="<?= esc(old('sell_price', $part->sell_price ?? '0')) ?>" class="border rounded px-3 py-2 w-full" required>
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">Stok <?= $part ? '(read-only)' : 'Awal' ?> <?= $part ? '' : '<span class="text-red-600">*</span>' ?></label>
      <input type="number" min="0" name="stock_qty" value="<?= esc(old('stock_qty', $part->stock_qty ?? '0')) ?>" class="border rounded px-3 py-2 w-full <?= $part ? 'bg-slate-100' : '' ?>" <?= $part ? 'readonly' : 'required' ?>>
      <?php if ($part): ?><p class="text-xs text-slate-500 mt-1">Perubahan stok harus lewat modul Inventori (InventoryService/ledger).</p><?php endif; ?>
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">Stok Minimum <span class="text-red-600">*</span></label>
      <input type="number" min="0" name="min_stock" value="<?= esc(old('min_stock', $part->min_stock ?? '0')) ?>" class="border rounded px-3 py-2 w-full" required>
    </div>
    <div class="flex gap-2">
      <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">Simpan</button>
      <a href="/parts" class="px-4 py-2 rounded text-sm border">Batal</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
