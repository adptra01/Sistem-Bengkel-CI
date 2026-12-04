<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="max-w-xl mx-auto">
  <div class="flex items-center gap-3 mb-6">
    <a aria-label="Kembali" href="/users" class="p-2 rounded-md border border-slate-200 bg-white text-slate-600 hover:bg-slate-50"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></a>
    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Tambah User</h1>
  </div>
  <form method="post" action="/users" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
    <?= csrf_field() ?>
    <div>
      <label class="block text-sm font-medium text-slate-700 mb-1.5" for="username">Username</label>
      <input id="username" name="username" type="text" required value="<?= esc(old('username') ?? '') ?>" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500">
    </div>
    <div>
      <label class="block text-sm font-medium text-slate-700 mb-1.5" for="email">Email</label>
      <input id="email" name="email" type="email" required value="<?= esc(old('email') ?? '') ?>" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500">
    </div>
    <div>
      <label class="block text-sm font-medium text-slate-700 mb-1.5" for="password">Password</label>
      <input id="password" name="password" type="password" required minlength="8" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500">
      <p class="text-xs text-slate-500 mt-1">Minimal 8 karakter.</p>
    </div>
    <div>
      <label class="block text-sm font-medium text-slate-700 mb-1.5" for="group">Group</label>
      <select id="group" name="group" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500">
        <option value="">Pilih group</option>
        <option value="owner" <?= old('group') === 'owner' ? 'selected' : '' ?>>Owner</option>
        <option value="cashier" <?= old('group') === 'cashier' ? 'selected' : '' ?>>Kasir</option>
      </select>
    </div>
    <div class="flex gap-2 pt-2">
      <button type="submit" class="px-4 py-2.5 rounded-md bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800">Simpan</button>
      <a href="/users" class="px-4 py-2.5 rounded-md border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
