<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto">
  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900">Pelanggan</h1>
      <p class="text-sm text-slate-500 mt-0.5">Data pelanggan dan kendaraan terdaftar.</p>
    </div>
    <a href="/customers/new" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
      Tambah Pelanggan
    </a>
  </div>

  <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="p-4 border-b border-slate-100">
      <form method="get" class="flex flex-col sm:flex-row gap-2">
        <div class="relative flex-1">
          <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari nama atau nomor HP..." class="w-full pl-9 pr-3 py-2 rounded-md border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500">
        </div>
        <button type="submit" class="px-4 py-2 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">Cari</button>
        <?php if (! empty($q)): ?><a href="/customers" class="px-4 py-2 rounded-md border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 text-center">Reset</a><?php endif; ?>
      </form>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
          <tr>
            <th class="text-left font-medium px-5 py-3">Nama</th>
            <th class="text-left font-medium px-4 py-3">No. HP</th>
            <th class="text-left font-medium px-4 py-3">Terdaftar</th>
            <th class="text-right font-medium px-5 py-3">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($customers as $customer): ?>
          <tr class="hover:bg-slate-50/60">
            <td class="px-5 py-3">
              <a href="/customers/<?= esc($customer->id) ?>" class="flex items-center gap-3 group">
                <span class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 font-semibold text-xs grid place-items-center shrink-0"><?= esc(strtoupper(mb_substr($customer->name, 0, 1))) ?></span>
                <span class="font-medium text-slate-900 group-hover:text-blue-600"><?= esc($customer->name) ?></span>
              </a>
            </td>
            <td class="px-4 py-3 text-slate-600"><?= esc($customer->phone ?? '-') ?></td>
            <td class="px-4 py-3 text-slate-500"><?= esc(date('d M Y', strtotime($customer->created_at ?? 'now'))) ?></td>
            <td class="px-5 py-3">
              <div class="flex items-center justify-end gap-2">
                <a href="/customers/<?= esc($customer->id) ?>" class="text-sm font-medium text-slate-700 hover:text-blue-600">Detail</a>
                <a href="/customers/<?= esc($customer->id) ?>/edit" class="text-sm font-medium text-slate-500 hover:text-slate-900">Edit</a>
                <?php if (! empty($isOwner)): ?>
                <form method="post" action="/customers/<?= esc($customer->id) ?>/delete" onsubmit="return confirm('Hapus pelanggan ini?');">
                  <?= csrf_field() ?>
                  <button type="submit" class="text-sm font-medium text-rose-600 hover:text-rose-700">Hapus</button>
                </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($customers)): ?><tr><td colspan="4" class="px-5 py-12 text-center text-slate-500">Belum ada data pelanggan.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
    <div class="px-5 py-4 border-t border-slate-100"><?= $pager->links() ?></div>
  </div>
</div>
<?= $this->endSection() ?>
