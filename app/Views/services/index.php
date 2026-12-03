<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="bg-white rounded shadow p-4">
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
    <h1 class="text-xl font-semibold">Jasa</h1>
    <?php if (! empty($isOwner)): ?>
      <a href="/services/new" class="inline-block bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">Tambah Jasa</a>
    <?php endif; ?>
  </div>
  <form method="get" class="mb-4 flex gap-2">
    <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari nama jasa..." class="border rounded px-3 py-2 text-sm w-full md:w-64">
    <button type="submit" class="bg-slate-700 text-white px-4 py-2 rounded text-sm">Cari</button>
    <?php if (! empty($q)): ?><a href="/services" class="px-4 py-2 rounded text-sm border">Reset</a><?php endif; ?>
  </form>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead><tr class="text-left border-b">
        <th class="py-2 pr-2">Nama</th>
        <th class="py-2 pr-2">Harga</th>
        <?php if (! empty($isOwner)): ?><th class="py-2">Aksi</th><?php endif; ?>
      </tr></thead>
      <tbody>
      <?php foreach ($services as $service): ?>
        <tr class="border-b">
          <td class="py-2 pr-2"><?= esc($service->name) ?></td>
          <td class="py-2 pr-2">Rp <?= number_format((float) $service->price, 0, ',', '.') ?></td>
          <?php if (! empty($isOwner)): ?>
          <td class="py-2">
            <div class="flex gap-2">
              <a href="/services/<?= esc($service->id) ?>/edit" class="text-blue-600 hover:underline">Edit</a>
              <form method="post" action="/services/<?= esc($service->id) ?>/delete" onsubmit="return confirm('Hapus jasa ini?');">
                <?= csrf_field() ?>
                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
              </form>
            </div>
          </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($services)): ?>
        <tr><td colspan="<?= ! empty($isOwner) ? '3' : '2' ?>" class="py-3 text-slate-500">Belum ada data jasa.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="mt-4"><?= $pager->links() ?></div>
</div>
<?= $this->endSection() ?>
