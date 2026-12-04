<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-2xl space-y-6">
  <div class="flex items-center gap-3">
    <a href="/users" class="inline-flex items-center gap-2 rounded-md border border-border bg-card px-3 py-2 text-sm font-medium text-foreground transition-colors hover:bg-accent">
      <?= ui('icon', ['name' => 'arrow-left', 'class' => 'size-4']) ?>
      Kembali
    </a>
    <div>
      <h1 class="text-xl font-bold tracking-tight text-foreground">Tambah User</h1>
      <p class="text-sm text-muted-foreground">Buat akun owner atau kasir baru.</p>
    </div>
  </div>

  <form method="post" action="/users" class="card p-6">
    <?= csrf_field() ?>

    <div class="space-y-5">
      <div>
        <label class="label" for="username">Username</label>
        <input id="username" name="username" type="text" required minlength="3" maxlength="30"
               value="<?= esc(old('username') ?? '') ?>" class="input" autocomplete="off">
        <p class="hint">3–30 karakter, tanpa spasi.</p>
      </div>

      <div>
        <label class="label" for="email">Email</label>
        <input id="email" name="email" type="email" required maxlength="254"
               value="<?= esc(old('email') ?? '') ?>" class="input" autocomplete="off">
      </div>

      <div>
        <label class="label" for="password">Password</label>
        <input id="password" name="password" type="password" required minlength="8" class="input" autocomplete="new-password">
        <p class="hint">Minimal 8 karakter.</p>
      </div>

      <div>
        <label class="label" for="group">Role</label>
        <select id="group" name="group" required class="input">
          <option value="">Pilih role</option>
          <option value="owner" <?= old('group') === 'owner' ? 'selected' : '' ?>>Owner</option>
          <option value="cashier" <?= old('group') === 'cashier' ? 'selected' : '' ?>>Kasir</option>
        </select>
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2 border-t border-border pt-5">
      <button type="submit" class="btn btn-primary">
        <?= ui('icon', ['name' => 'check', 'class' => 'size-4']) ?>
        Simpan User
      </button>
      <a href="/users" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
