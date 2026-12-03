<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="max-w-2xl">
  <div class="mb-4">
    <a href="/inventory" class="text-sm text-blue-600">&larr; Kembali ke Inventori</a>
    <h1 class="text-xl font-semibold mt-2">Penyesuaian Stok</h1>
    <p class="text-sm text-slate-500">Khusus Owner. Gunakan qty positif untuk menambah, negatif untuk mengurangi.</p>
  </div>

  <form method="post" action="/inventory/adjust" class="bg-white rounded shadow p-4 space-y-4">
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
      <label class="block text-sm font-medium mb-1">Qty Penyesuaian (+/-)</label>
      <input type="number" step="1" name="qty_signed" value="<?= esc(old('qty_signed') ?? '') ?>" class="border rounded px-3 py-2 w-full" required>
      <p class="text-xs text-slate-500 mt-1">Contoh: 2 untuk tambah, -1 untuk kurangi. Tidak boleh 0.</p>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Alasan / Catatan <span class="text-red-600">*</span></label>
      <textarea name="note" rows="3" class="border rounded px-3 py-2 w-full" required placeholder="Jelaskan alasan penyesuaian"><?= esc(old('note') ?? '') ?></textarea>
    </div>

    <div class="flex gap-2">
      <button type="submit" class="px-4 py-2 rounded bg-amber-600 text-white">Simpan Penyesuaian</button>
      <a href="/inventory" class="px-4 py-2 rounded border">Batal</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
