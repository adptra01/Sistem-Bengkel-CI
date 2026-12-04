<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="max-w-xl mx-auto">
  <div class="flex items-center gap-3 mb-6">
    <a aria-label="Kembali" href="/services" class="p-2 rounded-md border border-slate-200 bg-white text-slate-600 hover:bg-slate-50"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></a>
    <h1 class="text-2xl font-bold tracking-tight text-slate-900"><?= esc($title) ?></h1>
  </div>
  <form method="post" action="<?= esc($action) ?>" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
    <?= csrf_field() ?>
    <div>
      <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama <span class="text-rose-500">*</span></label>
      <input type="text" name="name" value="<?= esc(old('name', $service->name ?? '')) ?>" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500" required>
    </div>
    <div>
      <label class="block text-sm font-medium text-slate-700 mb-1.5">Harga <span class="text-rose-500">*</span></label>
      <input type="number" step="0.01" min="0" name="price" value="<?= esc(old('price', $service->price ?? '0')) ?>" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500" required>
    </div>
    <div class="flex gap-2 pt-2">
      <button type="submit" class="px-4 py-2.5 rounded-md bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800">Simpan</button>
      <a href="/services" class="px-4 py-2.5 rounded-md border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
