<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="bg-white rounded shadow p-4 max-w-xl">
  <h1 class="text-xl font-semibold mb-4"><?= esc($title) ?></h1>
  <form method="post" action="<?= esc($action) ?>" class="space-y-4">
    <?= csrf_field() ?>
    <div>
      <label class="block text-sm font-medium mb-1">Nama <span class="text-red-600">*</span></label>
      <input type="text" name="name" value="<?= esc(old('name', $service->name ?? '')) ?>" class="border rounded px-3 py-2 w-full" required>
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">Harga <span class="text-red-600">*</span></label>
      <input type="number" step="0.01" min="0" name="price" value="<?= esc(old('price', $service->price ?? '0')) ?>" class="border rounded px-3 py-2 w-full" required>
    </div>
    <div class="flex gap-2">
      <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">Simpan</button>
      <a href="/services" class="px-4 py-2 rounded text-sm border">Batal</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
