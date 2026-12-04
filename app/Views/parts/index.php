<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $fmt = fn($n) => 'Rp ' . number_format((float)$n, 0, ',', '.'); ?>
<div class="max-w-7xl mx-auto">
  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900">Katalog Sparepart</h1>
      <p class="text-sm text-slate-500 mt-0.5">Data master sparepart. Perubahan stok lewat modul Inventori.</p>
    </div>
    <?php if (! empty($isOwner)): ?>
      <a href="/parts/new" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Tambah Sparepart
      </a>
    <?php endif; ?>
  </div>
  <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="p-4 border-b border-slate-100">
      <form method="get" class="flex flex-col sm:flex-row gap-2">
        <div class="relative flex-1">
          <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari nama sparepart..." class="w-full pl-9 pr-3 py-2 rounded-md border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500">
        </div>
        <button type="submit" class="px-4 py-2 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">Cari</button>
        <?php if (! empty($q)): ?><a href="/parts" class="px-4 py-2 rounded-md border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 text-center">Reset</a><?php endif; ?>
      </form>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600"><tr>
          <th class="text-left font-medium px-5 py-3">Nama</th>
          <th class="text-right font-medium px-4 py-3">Harga Jual</th>
          <th class="text-right font-medium px-4 py-3">Stok</th>
          <th class="text-right font-medium px-4 py-3">Min. Stok</th>
          <?php if (! empty($isOwner)): ?><th class="text-right font-medium px-5 py-3">Aksi</th><?php endif; ?>
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
        <?php foreach ($parts as $part): $low = (int)$part->stock_qty <= (int)$part->min_stock; ?>
          <tr class="hover:bg-slate-50/60">
            <td class="px-5 py-3 font-medium text-slate-900"><?= esc($part->name) ?></td>
            <td class="px-4 py-3 text-right tabular-nums"><?= $fmt($part->sell_price) ?></td>
            <td class="px-4 py-3 text-right tabular-nums font-medium <?= $low ? 'text-rose-600' : 'text-slate-800' ?>"><?= esc((string)$part->stock_qty) ?></td>
            <td class="px-4 py-3 text-right tabular-nums text-slate-500"><?= esc((string)$part->min_stock) ?></td>
            <?php if (! empty($isOwner)): ?>
            <td class="px-5 py-3">
              <div class="flex items-center justify-end gap-3">
                <a href="/parts/<?= esc($part->id) ?>/edit" class="text-sm font-medium text-slate-700 hover:text-blue-600">Edit</a>
                <form method="post" action="/parts/<?= esc($part->id) ?>/delete" onsubmit="return confirm('Hapus sparepart ini?');">
                  <?= csrf_field() ?>
                  <button type="submit" class="text-sm font-medium text-rose-600 hover:text-rose-700">Hapus</button>
                </form>
              </div>
            </td>
            <?php endif; ?>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($parts)): ?><tr><td colspan="<?= ! empty($isOwner) ? '5' : '4' ?>" class="px-5 py-12 text-center text-slate-500">Belum ada data sparepart.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
    <div class="px-5 py-4 border-t border-slate-100"><?= $pager->links() ?></div>
  </div>
</div>
<?= $this->endSection() ?>
