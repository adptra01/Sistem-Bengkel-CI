<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="max-w-2xl">
  <div class="mb-4">
    <a href="/inventory" class="text-sm text-blue-600">&larr; Kembali ke Inventori</a>
    <h1 class="text-xl font-semibold mt-2">Stok Masuk</h1>
    <p class="text-sm text-slate-500">Catat penerimaan stok dari supplier.</p>
  </div>

  <form method="post" action="/inventory/in" class="bg-white rounded shadow p-4 space-y-4">
    <?= csrf_field() ?>

    <div>
      <label class="block text-sm font-medium mb-1">Sparepart</label>
      <select name="part_id" class="border rounded px-3 py-2 w-full" required>
        <option value="">-- Pilih Sparepart --</option>
        <?php foreach ($parts as $part): ?>
          <option value="<?= esc((string) $part->id) ?>" <?= (string) old('part_id') === (string) $part->id ? 'selected' : '' ?>>
            <?= esc($part->name) ?> (Stok: <?= esc((string) $part->stock_qty) ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Supplier</label>
      <select name="supplier_id" class="border rounded px-3 py-2 w-full" required>
        <option value="">-- Pilih Supplier --</option>
        <?php foreach ($suppliers as $supplier): ?>
          <option value="<?= esc((string) $supplier->id) ?>" <?= (string) old('supplier_id') === (string) $supplier->id ? 'selected' : '' ?>>
            <?= esc($supplier->name) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium mb-1">Qty Masuk</label>
        <input type="number" min="1" name="qty" value="<?= esc(old('qty') ?? '1') ?>" class="border rounded px-3 py-2 w-full" required>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Tanggal Transaksi</label>
        <input type="date" name="transaction_date" value="<?= esc(old('transaction_date') ?? date('Y-m-d')) ?>" class="border rounded px-3 py-2 w-full" required>
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Catatan</label>
      <textarea name="note" rows="3" class="border rounded px-3 py-2 w-full" placeholder="Contoh: penerimaan dari supplier"><?= esc(old('note') ?? '') ?></textarea>
    </div>

    <div class="flex gap-2">
      <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white">Simpan Stok Masuk</button>
      <a href="/inventory" class="px-4 py-2 rounded border">Batal</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
