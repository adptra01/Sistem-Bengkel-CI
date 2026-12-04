<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto">
  <div class="flex items-center gap-3 mb-6">
    <a aria-label="Kembali" href="/inventory" class="p-2 rounded-md border border-slate-200 bg-white text-slate-600 hover:bg-slate-50"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></a>
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900">Stok Masuk</h1>
      <p class="text-sm text-slate-500">Catat penerimaan stok dari supplier.</p>
    </div>
  </div>
  <form method="post" action="/inventory/in" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
    <?= csrf_field() ?>
    <div>
      <label class="block text-sm font-medium text-slate-700 mb-1.5">Sparepart</label>
      <select name="part_id" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500" required>
        <option value="">Pilih sparepart...</option>
        <?php $sel = old('part_id') ?? ($selectedPartId ?? 0); ?>
        <?php foreach ($parts as $part): ?>
          <option value="<?= esc((string)$part->id) ?>" <?= (string)$sel === (string)$part->id ? 'selected' : '' ?>><?= esc($part->name) ?> (Stok: <?= esc((string)$part->stock_qty) ?>)</option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="block text-sm font-medium text-slate-700 mb-1.5">Supplier</label>
      <select name="supplier_id" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500" required>
        <option value="">Pilih supplier...</option>
        <?php foreach ($suppliers as $supplier): ?>
          <option value="<?= esc((string)$supplier->id) ?>" <?= (string)old('supplier_id') === (string)$supplier->id ? 'selected' : '' ?>><?= esc($supplier->name) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Qty Masuk</label>
        <input type="number" min="1" name="qty" value="<?= esc(old('qty') ?? '1') ?>" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500" required>
      </div>
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Transaksi</label>
        <input type="date" name="transaction_date" value="<?= esc(old('transaction_date') ?? date('Y-m-d')) ?>" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500" required>
      </div>
    </div>
    <div>
      <label class="block text-sm font-medium text-slate-700 mb-1.5">Catatan</label>
      <textarea name="note" rows="3" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500" placeholder="Contoh: penerimaan dari supplier"><?= esc(old('note') ?? '') ?></textarea>
    </div>
    <div class="flex gap-2 pt-2">
      <button type="submit" class="px-4 py-2.5 rounded-md bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800">Simpan Stok Masuk</button>
      <a href="/inventory" class="px-4 py-2.5 rounded-md border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
