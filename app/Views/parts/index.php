<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="bg-white rounded shadow p-4">
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
    <h1 class="text-xl font-semibold">Sparepart</h1>
    <?php if (! empty($isOwner)): ?>
      <a href="/parts/new" class="inline-block bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">Tambah Sparepart</a>
    <?php endif; ?>
  </div>
  <form method="get" class="mb-4 flex gap-2">
    <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari nama sparepart..." class="border rounded px-3 py-2 text-sm w-full md:w-64">
    <button type="submit" class="bg-slate-700 text-white px-4 py-2 rounded text-sm">Cari</button>
    <?php if (! empty($q)): ?><a href="/parts" class="px-4 py-2 rounded text-sm border">Reset</a><?php endif; ?>
  </form>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead><tr class="text-left border-b">
        <th class="py-2 pr-2">Nama</th>
        <th class="py-2 pr-2">Harga Jual</th>
        <th class="py-2 pr-2">Stok</th>
        <th class="py-2 pr-2">Min. Stok</th>
        <?php if (! empty($isOwner)): ?><th class="py-2">Aksi</th><?php endif; ?>
      </tr></thead>
      <tbody>
      <?php foreach ($parts as $part): ?>
        <tr class="border-b">
          <td class="py-2 pr-2"><?= esc($part->name) ?></td>
          <td class="py-2 pr-2">Rp <?= number_format((float) $part->sell_price, 0, ',', '.') ?></td>
          <td class="py-2 pr-2"><?= esc($part->stock_qty) ?></td>
          <td class="py-2 pr-2"><?= esc($part->min_stock) ?></td>
          <?php if (! empty($isOwner)): ?>
          <td class="py-2">
            <div class="flex gap-2">
              <a href="/parts/<?= esc($part->id) ?>/edit" class="text-blue-600 hover:underline">Edit</a>
              <form method="post" action="/parts/<?= esc($part->id) ?>/delete" onsubmit="return confirm('Hapus sparepart ini?');">
                <?= csrf_field() ?>
                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
              </form>
            </div>
          </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($parts)): ?>
        <tr><td colspan="<?= ! empty($isOwner) ? '5' : '4' ?>" class="py-3 text-slate-500">Belum ada data sparepart.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="mt-4"><?= $pager->links() ?></div>
</div>
<?= $this->endSection() ?>
