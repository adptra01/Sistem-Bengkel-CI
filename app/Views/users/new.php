<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="bg-white rounded shadow p-4 max-w-xl">
  <h2 class="font-semibold mb-4">Tambah User</h2>
  <form method="post" action="/users" class="space-y-4">
    <?= csrf_field() ?>

    <div>
      <label class="block text-sm text-slate-600 mb-1" for="username">Username</label>
      <input id="username" name="username" type="text" required value="<?= esc(old('username') ?? '') ?>"
             class="w-full border rounded px-3 py-2">
    </div>

    <div>
      <label class="block text-sm text-slate-600 mb-1" for="email">Email</label>
      <input id="email" name="email" type="email" required value="<?= esc(old('email') ?? '') ?>"
             class="w-full border rounded px-3 py-2">
    </div>

    <div>
      <label class="block text-sm text-slate-600 mb-1" for="password">Password</label>
      <input id="password" name="password" type="password" required minlength="8"
             class="w-full border rounded px-3 py-2">
      <p class="text-xs text-slate-500 mt-1">Minimal 8 karakter.</p>
    </div>

    <div>
      <label class="block text-sm text-slate-600 mb-1" for="group">Group</label>
      <select id="group" name="group" required class="w-full border rounded px-3 py-2">
        <option value="">Pilih group</option>
        <option value="owner" <?= old('group') === 'owner' ? 'selected' : '' ?>>Owner</option>
        <option value="cashier" <?= old('group') === 'cashier' ? 'selected' : '' ?>>Kasir</option>
      </select>
    </div>

    <div class="flex gap-2">
      <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded hover:bg-slate-700">Simpan</button>
      <a href="/users" class="px-4 py-2 rounded border border-slate-300 hover:bg-slate-50">Batal</a>
    </div>
  </form>
</div>

<?= $this->endSection() ?>
