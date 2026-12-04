<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto">
  <div class="flex items-center gap-3 mb-6">
    <a aria-label="Kembali" href="/inventory" class="p-2 rounded-md border border-slate-200 bg-white text-slate-600 hover:bg-slate-50"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></a>
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900">Riwayat Stok</h1>
      <p class="text-sm text-slate-500">Ledger mutasi stok (IN/OUT/ADJ).</p>
    </div>
  </div>

  <form method="get" class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 mb-4 grid sm:grid-cols-2 lg:grid-cols-5 gap-3">
    <div>
      <label class="block text-sm font-medium text-slate-700 mb-1.5">Sparepart</label>
      <select name="part_id" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500">
        <option value="">Semua</option>
        <?php foreach ($parts as $part): ?>
          <option value="<?= esc((string)$part->id) ?>" <?= (string)($filters['part_id'] ?? '') === (string)$part->id ? 'selected' : '' ?>><?= esc($part->name) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="block text-sm font-medium text-slate-700 mb-1.5">Tipe</label>
      <select name="type" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500">
        <option value="">Semua</option>
        <?php foreach (['IN' => 'IN (Masuk)', 'OUT' => 'OUT (Keluar)', 'ADJ' => 'ADJ (Penyesuaian)'] as $val => $label): ?>
          <option value="<?= esc($val) ?>" <?= ($filters['type'] ?? '') === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="block text-sm font-medium text-slate-700 mb-1.5">Dari Tanggal</label>
      <input type="date" name="date_from" value="<?= esc($filters['date_from'] ?? '') ?>" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500">
    </div>
    <div>
      <label class="block text-sm font-medium text-slate-700 mb-1.5">Sampai Tanggal</label>
      <input type="date" name="date_to" value="<?= esc($filters['date_to'] ?? '') ?>" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500">
    </div>
    <div class="flex items-end gap-2">
      <button class="px-3 py-2 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 flex-1">Filter</button>
      <a href="/inventory/history" class="px-3 py-2 rounded-md border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 text-center flex-1">Reset</a>
    </div>
  </form>

  <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600"><tr>
          <th class="text-left font-medium px-5 py-3">Tanggal</th>
          <th class="text-left font-medium px-4 py-3">Sparepart</th>
          <th class="text-left font-medium px-4 py-3">Tipe</th>
          <th class="text-right font-medium px-4 py-3">Qty</th>
          <th class="text-right font-medium px-4 py-3">Stok Setelah</th>
          <th class="text-left font-medium px-4 py-3">Catatan</th>
          <th class="text-left font-medium px-5 py-3">User</th>
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($transactions as $tx): $type = (string)$tx->type; $badge = $type === 'IN' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($type === 'OUT' ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-amber-50 text-amber-700 border-amber-200'); $date = $tx->transaction_date ? date('d-m-Y H:i', strtotime((string)$tx->transaction_date)) : '-'; ?>
          <tr class="hover:bg-slate-50/60">
            <td class="px-5 py-3 whitespace-nowrap text-slate-600"><?= esc($date) ?></td>
            <td class="px-4 py-3 font-medium text-slate-800"><?= esc($tx->part_name ?? ('#' . $tx->part_id)) ?></td>
            <td class="px-4 py-3"><span class="inline-flex px-2 py-0.5 rounded text-xs font-semibold border <?= $badge ?>"><?= esc($type) ?></span></td>
            <td class="px-4 py-3 text-right font-semibold tabular-nums <?= (int)$tx->qty < 0 ? 'text-rose-600' : 'text-emerald-700' ?>"><?= esc((string)$tx->qty) ?></td>
            <td class="px-4 py-3 text-right tabular-nums"><?= esc((string)$tx->stock_after) ?></td>
            <td class="px-4 py-3 text-slate-500"><?= esc($tx->note ?? '-') ?></td>
            <td class="px-5 py-3 text-slate-600"><?= esc($tx->user_name ?? ($tx->created_by ? '#' . $tx->created_by : '-')) ?></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($transactions)): ?><tr><td colspan="7" class="px-5 py-12 text-center text-slate-500">Belum ada riwayat stok.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
    <div class="px-5 py-4 border-t border-slate-100"><?= $pager->links('default', 'default_full') ?></div>
  </div>
</div>
<?= $this->endSection() ?>
