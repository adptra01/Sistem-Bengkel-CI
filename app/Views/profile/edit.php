<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
  $role = $groups[0] ?? 'cashier';
  $roleLabel = $role === 'owner' ? 'Owner' : 'Kasir';
?>
<div class="mx-auto max-w-3xl space-y-6">
  <div>
    <h1 class="text-2xl font-bold tracking-tight text-foreground">Profil Saya</h1>
    <p class="mt-1 text-sm text-muted-foreground">Perbarui username, email, atau kata sandi akun Anda.</p>
  </div>

  <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_16rem]">
    <form method="post" action="/profile" class="card p-6">
      <?= csrf_field() ?>

      <div class="space-y-5">
        <div>
          <label class="label" for="username">Username</label>
          <input id="username" name="username" type="text" required minlength="3" maxlength="30"
                 value="<?= esc(old('username', $user->username ?? '')) ?>" class="input">
          <p class="hint">3–30 karakter, tanpa spasi.</p>
        </div>

        <div>
          <label class="label" for="email">Email</label>
          <input id="email" name="email" type="email" required maxlength="254"
                 value="<?= esc(old('email', $email)) ?>" class="input">
          <p class="hint">Perubahan email memerlukan password saat ini.</p>
        </div>

        <div class="rounded-lg border border-border bg-muted/40 p-4">
          <div class="mb-4 flex items-center gap-2">
            <?= ui('icon', ['name' => 'lock', 'class' => 'size-4 text-muted-foreground']) ?>
            <p class="text-sm font-medium text-foreground">Ubah kata sandi</p>
          </div>

          <div class="space-y-4">
            <div>
              <label class="label" for="current_password">Password Saat Ini</label>
              <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="input">
              <p class="hint">Wajib diisi jika mengubah email atau password.</p>
            </div>
            <div>
              <label class="label" for="password">Password Baru <span class="font-normal text-muted-foreground">(opsional)</span></label>
              <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" class="input">
              <p class="hint">Minimal 8 karakter. Biarkan kosong jika tidak ingin mengganti.</p>
            </div>
            <div>
              <label class="label" for="password_confirm">Konfirmasi Password Baru</label>
              <input id="password_confirm" name="password_confirm" type="password" minlength="8" autocomplete="new-password" class="input">
            </div>
          </div>
        </div>
      </div>

      <div class="mt-6 flex flex-wrap items-center gap-2 border-t border-border pt-5">
        <button type="submit" class="btn btn-primary">
          <?= ui('icon', ['name' => 'check', 'class' => 'size-4']) ?>
          Simpan Profil
        </button>
        <a href="/dashboard" class="btn btn-outline">Batal</a>
      </div>
    </form>

    <aside class="space-y-4">
      <div class="card p-5">
        <div class="flex items-center gap-3">
          <?= ui('avatar', ['name' => (string) ($user->username ?? 'User'), 'size' => 'lg']) ?>
          <div class="min-w-0">
            <p class="truncate font-semibold text-foreground"><?= esc($user->username ?? '-') ?></p>
            <p class="truncate text-xs text-muted-foreground"><?= esc($email ?: '-') ?></p>
          </div>
        </div>
        <div class="mt-4 flex items-center justify-between border-t border-border pt-4">
          <span class="text-xs text-muted-foreground">Role</span>
          <span class="badge <?= $role === 'owner' ? 'badge-info' : 'badge-secondary' ?>"><?= esc($roleLabel) ?></span>
        </div>
        <div class="mt-2 flex items-center justify-between">
          <span class="text-xs text-muted-foreground">Status</span>
          <?= ui('badge', [
              'label' => $user->isBanned() ? 'Nonaktif' : 'Aktif',
              'variant' => $user->isBanned() ? 'secondary' : 'success',
              'dot' => true,
          ]) ?>
        </div>
      </div>

      <div class="rounded-lg border border-primary/20 bg-primary/5 p-4 text-xs leading-relaxed text-muted-foreground">
        <?= ui('icon', ['name' => 'shield', 'class' => 'mb-2 size-4 text-primary']) ?>
        Akun Anda hanya dapat mengubah profil sendiri. Role dan status akun dikelola oleh Owner melalui Manajemen User.
      </div>
    </aside>
  </div>
</div>
<?= $this->endSection() ?>
