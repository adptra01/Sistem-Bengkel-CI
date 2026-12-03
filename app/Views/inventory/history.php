<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
  <div>
    <a href="/inventory" class="text-sm text-blue-600">&larr; Kembali ke Inventori</a>
    <h1 class="text-xl font-semibold mt-2">Riwayat Stok</h1>
    <p class="text-sm text-slate-500">Ledger mutasi stok (IN/OUT/ADJ).</p>
  </div>
</div>

<form method="get" class="bg-white rounded shadow p-4 mb-4 grid md:grid-cols-5 gap-3 text-sm">
  <div>
    <label class="block mb-1 font-medium">Sparepart</label>
    <select name="part_id" class="border rounded px-3 py-2 w-full">
      <option value="">Semua</option>
      <?php foreach ($parts as $part): ?>
        <option value="<?= esc((string) $part->id) ?>" <?= (string) ($filters['part_id'] ?? '') === (string) $part->id ? 'selected' : '' ?>><?= esc($part->name) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div>
    <label class="block mb-1 font-medium">Tipe</label>
    <select name="type" class="border rounded px-3 py-2 w-full">
      <option value="">Semua</option>
      <?php foreach (['IN' => 'IN (Masuk)', 'OUT' => 'OUT (Keluar)', 'ADJ' => 'ADJ (Penyesuaian)'] as $val => $label): ?>
        <option value="<?= esc($val) ?>" <?= ($filters['type'] ?? '') === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div>
    <label class="block mb-1 font-medium">Dari Tanggal</label>
    <input type="date" name="date_from" value="<?= esc($filters['date_from'] ?? '') ?>" class="border rounded px-3 py-2 w-full">
  </div>
  <div>
    <label class="block mb-1 font-medium">Sampai Tanggal</label>
    <input type="date" name="date_to" value="<?= esc($filters['date_to'] ?? '') ?>" class="border rounded px-3 py-2 w-full">
  </div>
  <div class="flex items-end gap-2">
    <button class="px-3 py-2 rounded bg-slate-800 text-white w-full">Filter</button>
    <a href="/inventory/history" class="px-3 py-2 rounded border w-full text-center">Reset</a>
  </div>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
  <table class="w-full text-sm">
    <thead>
      <tr class="text-left border-b bg-slate-50">
        <th class="p-3">Tanggal</th>
        <th class="p-3">Sparepart</th>
        <th class="p-3">Tipe</th>
        <th class="p-3">Qty</th>
        <th class="p-3">Stok Setelah</th>
        <th class="p-3">Catatan</th>
        <th class="p-3">User</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($transactions as $tx): ?>
        <?php
          $type = (string) $tx->type;
          $badge = $type === 'IN' ? 'bg-green-100 text-green-700' : ($type === 'OUT' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700');
          $date = $tx->transaction_date ? date('d-m-Y H:i', strtotime((string) $tx->transaction_date)) : '-';
        ?>
        <tr class="border-b">
          <td class="p-3 whitespace-nowrap"><?= esc($date) ?></td>
          <td class="p-3"><?= esc($tx->part_name ?? ('#' . $tx->part_id)) ?></td>
          <td class="p-3"><span class="inline-block px-2 py-1 text-xs rounded <?= $badge ?>"><?= esc($type) ?></span></td>
          <td class="p-3 font-medium <?= (int) $tx->qty < 0 ? 'text-red-700' : 'text-green-700' ?>"><?= esc((string) $tx->qty) ?></td>
          <td class="p-3"><?= esc((string) $tx->stock_after) ?></td>
          <td class="p-3"><?= esc($tx->note ?? '-') ?></td>
          <td class="p-3"><?= esc($tx->user_name ?? ($tx->created_by ? '#' . $tx->created_by : '-')) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($transactions)): ?>
        <tr><td colspan="7" class="p-4 text-slate-500">Belum ada riwayat stok.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<div class="mt-4">
  <?= $pager->links('default', 'default_full') ?>
</div>
<?= $this->endSection() ?>
