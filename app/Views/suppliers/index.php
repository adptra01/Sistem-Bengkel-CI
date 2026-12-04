<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto">
  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900">Supplier</h1>
      <p class="text-sm text-slate-500 mt-0.5">Data pemasok sparepart.</p>
    </div>
    <?php if (! empty($isOwner)): ?>
      <a href="/suppliers/new" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Tambah Supplier
      </a>
    <?php endif; ?>
  </div>
  <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="p-4 border-b border-slate-100">
      <form method="get" class="flex flex-col sm:flex-row gap-2">
        <div class="relative flex-1">
          <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari nama atau HP..." class="w-full pl-9 pr-3 py-2 rounded-md border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500">
        </div>
        <button type="submit" class="px-4 py-2 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">Cari</button>
        <?php if (! empty($q)): ?><a href="/suppliers" class="px-4 py-2 rounded-md border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 text-center">Reset</a><?php endif; ?>
      </form>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600"><tr>
          <th class="text-left font-medium px-5 py-3">Nama</th>
          <th class="text-left font-medium px-4 py-3">No. HP</th>
          <th class="text-left font-medium px-4 py-3">Alamat</th>
          <?php if (! empty($isOwner)): ?><th class="text-right font-medium px-5 py-3">Aksi</th><?php endif; ?>
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
        <?php foreach ($suppliers as $supplier): ?>
          <tr class="hover:bg-slate-50/60">
            <td class="px-5 py-3 font-medium text-slate-900"><?= esc($supplier->name) ?></td>
            <td class="px-4 py-3 text-slate-600"><?= esc($supplier->phone ?? '-') ?></td>
            <td class="px-4 py-3 text-slate-500 max-w-xs truncate"><?= esc($supplier->address ?? '-') ?></td>
            <?php if (! empty($isOwner)): ?>
            <td class="px-5 py-3">
              <div class="flex items-center justify-end gap-3">
                <a href="/suppliers/<?= esc($supplier->id) ?>/edit" class="text-sm font-medium text-slate-700 hover:text-blue-600">Edit</a>
                <form method="post" action="/suppliers/<?= esc($supplier->id) ?>/delete" onsubmit="return confirm('Hapus supplier ini?');">
                  <?= csrf_field() ?>
                  <button type="submit" class="text-sm font-medium text-rose-600 hover:text-rose-700">Hapus</button>
                </form>
              </div>
            </td>
            <?php endif; ?>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($suppliers)): ?><tr><td colspan="<?= ! empty($isOwner) ? '4' : '3' ?>" class="px-5 py-12 text-center text-slate-500">Belum ada data supplier.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
    <div class="px-5 py-4 border-t border-slate-100"><?= $pager->links() ?></div>
  </div>
</div>
<?= $this->endSection() ?>
