<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="bg-white rounded shadow p-4 max-w-xl">
  <h1 class="text-xl font-semibold mb-4"><?= esc($title) ?></h1>
  <form method="post" action="<?= esc($action) ?>" class="space-y-4">
    <?= csrf_field() ?>
    <div>
      <label class="block text-sm font-medium mb-1">Pelanggan <span class="text-red-600">*</span></label>
      <select name="customer_id" class="border rounded px-3 py-2 w-full" required>
        <option value="">-- Pilih Pelanggan --</option>
        <?php $selectedCustomer = old('customer_id', $vehicle->customer_id ?? ''); ?>
        <?php foreach ($customers as $c): ?>
          <option value="<?= esc($c->id) ?>" <?= (string) $selectedCustomer === (string) $c->id ? 'selected' : '' ?>><?= esc($c->name) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">Nomor Polisi <span class="text-red-600">*</span></label>
      <input type="text" name="plate_number" value="<?= esc(old('plate_number', $vehicle->plate_number ?? '')) ?>" class="border rounded px-3 py-2 w-full" required>
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">Merk</label>
      <input type="text" name="brand" value="<?= esc(old('brand', $vehicle->brand ?? '')) ?>" class="border rounded px-3 py-2 w-full">
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">Model</label>
      <input type="text" name="model" value="<?= esc(old('model', $vehicle->model ?? '')) ?>" class="border rounded px-3 py-2 w-full">
    </div>
    <div class="flex gap-2">
      <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">Simpan</button>
      <a href="/vehicles" class="px-4 py-2 rounded text-sm border">Batal</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
