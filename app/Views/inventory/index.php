<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
  $fmt = fn($n) => 'Rp ' . number_format((float)$n, 0, ',', '.');
  $filter = $filter ?? '';
  $tabs = [
    ['key'=>'','label'=>'Semua','count'=>$totalCount ?? count($parts)],
    ['key'=>'low','label'=>'Stok Menipis','count'=>$lowCount ?? 0],
    ['key'=>'out','label'=>'Stok Habis','count'=>$outCount ?? 0],
  ];
  $isOwner = function_exists('auth') && auth()->user() && auth()->user()->inGroup('owner');
  $qs = function($extra=[]) use ($q) { $p = array_filter(array_merge(['q'=>$q], $extra), fn($v)=>$v!=='' && $v!==null); return $p ? '?'.http_build_query($p) : ''; };
?>
<div class="max-w-7xl mx-auto">
  <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900">Inventory Sparepart</h1>
      <p class="text-sm text-slate-500 mt-0.5">Pantau stok, mutasi, dan penyesuaian sparepart.</p>
    </div>
    <div class="flex flex-wrap gap-2">
      <a href="/inventory/in" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Stok Masuk
      </a>
      <?php if ($isOwner): ?>
        <a href="/inventory/adjust" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50">Stock Opname</a>
      <?php endif; ?>
      <a href="/inventory/export" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50">Export CSV</a>
      <a href="/parts/new" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50">+ Sparepart Baru</a>
    </div>
  </div>

  <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="p-4 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center gap-3">
      <div class="flex items-center gap-1 p-1 rounded-lg bg-slate-100 overflow-x-auto">
        <?php foreach ($tabs as $t): $active = $filter === $t['key']; ?>
          <a href="/inventory<?= $qs(['filter'=>$t['key']]) ?>" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md text-sm font-medium whitespace-nowrap transition <?= $active ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' ?>">
            <?= esc($t['label']) ?>
            <span class="inline-flex items-center justify-center min-w-[1.5rem] h-5 px-1.5 rounded-full text-xs <?= $active ? 'bg-slate-900 text-white' : 'bg-slate-200 text-slate-600' ?>"><?= (int)$t['count'] ?></span>
          </a>
        <?php endforeach; ?>
      </div>
      <form method="get" class="flex flex-1 gap-2">
        <input type="hidden" name="filter" value="<?= esc($filter) ?>">
        <div class="relative flex-1">
          <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari kode atau nama part..." class="w-full pl-9 pr-3 py-2 rounded-md border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500">
        </div>
        <button type="submit" class="px-4 py-2 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">Cari</button>
      </form>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
          <tr>
            <th class="text-left font-medium px-5 py-3">Kode</th>
            <th class="text-left font-medium px-4 py-3">Nama Barang</th>
            <th class="text-right font-medium px-4 py-3">Harga Jual</th>
            <th class="text-left font-medium px-4 py-3 w-56">Stok</th>
            <th class="text-left font-medium px-4 py-3">Status</th>
            <th class="text-right font-medium px-5 py-3">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($parts as $part): ?>
            <?php
              $stock = (int)$part->stock_qty; $min = (int)$part->min_stock;
              $out = $stock <= 0; $low = !$out && $stock <= $min;
              $pct = min(100, (int)round(($stock / max(1, $min * 2)) * 100));
              $barClass = $out ? 'bg-rose-500' : ($low ? 'bg-amber-500' : 'bg-emerald-500');
            ?>
          <tr class="hover:bg-slate-50/60">
            <td class="px-5 py-3 font-mono text-xs text-slate-600 whitespace-nowrap"><?= esc($part->sku ?: '-') ?></td>
            <td class="px-4 py-3">
              <div class="font-medium text-slate-900"><?= esc($part->name) ?></div>
              <div class="text-xs text-slate-500">Min. stok <?= esc((string)$min) ?></div>
            </td>
            <td class="px-4 py-3 text-right font-medium tabular-nums whitespace-nowrap"><?= $fmt($part->sell_price) ?></td>
            <td class="px-4 py-3">
              <div class="flex items-center gap-2">
                <span class="font-semibold tabular-nums <?= $out ? 'text-rose-600' : ($low ? 'text-amber-600' : 'text-slate-900') ?>"><?= $stock ?></span>
                <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden"><div class="h-full rounded-full <?= $barClass ?>" style="width:<?= $pct ?>%"></div></div>
              </div>
            </td>
            <td class="px-4 py-3">
              <?php if ($out): ?>
                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200">Habis</span>
              <?php elseif ($low): ?>
                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">Menipis</span>
              <?php else: ?>
                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Aman</span>
              <?php endif; ?>
            </td>
            <td class="px-5 py-3">
              <div class="flex items-center justify-end gap-3 whitespace-nowrap">
                <a href="/inventory/history?part_id=<?= $part->id ?>" class="text-sm font-medium text-slate-600 hover:text-blue-600">Mutasi</a>
                <a href="/parts/<?= $part->id ?>/edit" class="text-sm font-medium text-slate-600 hover:text-slate-900">Edit</a>
                <a href="/inventory/in?part_id=<?= $part->id ?>" class="text-sm font-medium text-slate-900 hover:text-blue-600">Restock</a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($parts)): ?><tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">Tidak ada data sparepart.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
    <div class="px-5 py-4 border-t border-slate-100"><?= $pager->links('default', 'default_full') ?></div>
  </div>
</div>
<?= $this->endSection() ?>
