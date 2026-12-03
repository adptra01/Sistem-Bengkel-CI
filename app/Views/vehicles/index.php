<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="bg-white rounded shadow p-4">
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
    <h1 class="text-xl font-semibold">Kendaraan</h1>
    <a href="/vehicles/new" class="inline-block bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">Tambah Kendaraan</a>
  </div>
  <form method="get" class="mb-4 flex gap-2">
    <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari plat, merk, model, pelanggan..." class="border rounded px-3 py-2 text-sm w-full md:w-80">
    <button type="submit" class="bg-slate-700 text-white px-4 py-2 rounded text-sm">Cari</button>
    <?php if (! empty($q)): ?><a href="/vehicles" class="px-4 py-2 rounded text-sm border">Reset</a><?php endif; ?>
  </form>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead><tr class="text-left border-b">
        <th class="py-2 pr-2">Plat</th>
        <th class="py-2 pr-2">Pelanggan</th>
        <th class="py-2 pr-2">Merk</th>
        <th class="py-2 pr-2">Model</th>
        <th class="py-2">Aksi</th>
      </tr></thead>
      <tbody>
      <?php foreach ($vehicles as $vehicle): ?>
        <tr class="border-b">
          <td class="py-2 pr-2 font-medium"><?= esc($vehicle->plate_number) ?></td>
          <td class="py-2 pr-2"><?= esc($vehicle->customer_name ?? '-') ?></td>
          <td class="py-2 pr-2"><?= esc($vehicle->brand ?? '-') ?></td>
          <td class="py-2 pr-2"><?= esc($vehicle->model ?? '-') ?></td>
          <td class="py-2">
            <div class="flex gap-2">
              <a href="/vehicles/<?= esc($vehicle->id) ?>/edit" class="text-blue-600 hover:underline">Edit</a>
              <?php if (! empty($isOwner)): ?>
              <form method="post" action="/vehicles/<?= esc($vehicle->id) ?>/delete" onsubmit="return confirm('Hapus kendaraan ini?');">
                <?= csrf_field() ?>
                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
              </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($vehicles)): ?>
        <tr><td colspan="5" class="py-3 text-slate-500">Belum ada data kendaraan.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="mt-4"><?= $pager->links() ?></div>
</div>
<?= $this->endSection() ?>
