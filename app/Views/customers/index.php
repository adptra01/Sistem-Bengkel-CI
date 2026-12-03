<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="bg-white rounded shadow p-4">
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
    <h1 class="text-xl font-semibold">Pelanggan</h1>
    <a href="/customers/new" class="inline-block bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">Tambah Pelanggan</a>
  </div>
  <form method="get" class="mb-4 flex gap-2">
    <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari nama atau HP..." class="border rounded px-3 py-2 text-sm w-full md:w-64">
    <button type="submit" class="bg-slate-700 text-white px-4 py-2 rounded text-sm">Cari</button>
    <?php if (! empty($q)): ?><a href="/customers" class="px-4 py-2 rounded text-sm border">Reset</a><?php endif; ?>
  </form>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead><tr class="text-left border-b">
        <th class="py-2 pr-2">Nama</th>
        <th class="py-2 pr-2">HP</th>
        <th class="py-2">Aksi</th>
      </tr></thead>
      <tbody>
      <?php foreach ($customers as $customer): ?>
        <tr class="border-b">
          <td class="py-2 pr-2"><?= esc($customer->name) ?></td>
          <td class="py-2 pr-2"><?= esc($customer->phone ?? '-') ?></td>
          <td class="py-2">
            <div class="flex gap-2">
              <a href="/customers/<?= esc($customer->id) ?>/edit" class="text-blue-600 hover:underline">Edit</a>
              <?php if (! empty($isOwner)): ?>
              <form method="post" action="/customers/<?= esc($customer->id) ?>/delete" onsubmit="return confirm('Hapus pelanggan ini?');">
                <?= csrf_field() ?>
                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
              </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($customers)): ?>
        <tr><td colspan="3" class="py-3 text-slate-500">Belum ada data pelanggan.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="mt-4"><?= $pager->links() ?></div>
</div>
<?= $this->endSection() ?>
