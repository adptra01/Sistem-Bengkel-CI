<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
  $isSelf = (int) $user->id === (int) auth()->id();
  $selectedGroup = old('group', $groups[0] ?? 'cashier');
  $isActive = (int) old('active', $user->isBanned() ? 0 : 1) === 1;
?>
<div class="mx-auto max-w-2xl space-y-6">
  <div class="flex items-center gap-3">
    <a href="/users" class="inline-flex items-center gap-2 rounded-md border border-border bg-card px-3 py-2 text-sm font-medium text-foreground transition-colors hover:bg-accent">
      <?= ui('icon', ['name' => 'arrow-left', 'class' => 'size-4']) ?>
      Kembali
    </a>
    <div>
      <h1 class="text-xl font-bold tracking-tight text-foreground">Edit User</h1>
      <p class="text-sm text-muted-foreground"><?= esc($user->username ?? '') ?> · ID #<?= esc((string) $user->id) ?></p>
    </div>
  </div>

  <form method="post" action="/users/<?= esc((string) $user->id) ?>/update" class="card p-6">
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
      </div>

      <div>
        <label class="label" for="group">Role</label>
        <select id="group" name="group" required class="input" <?= $isSelf ? 'disabled' : '' ?>>
          <option value="owner" <?= $selectedGroup === 'owner' ? 'selected' : '' ?>>Owner</option>
          <option value="cashier" <?= $selectedGroup === 'cashier' ? 'selected' : '' ?>>Kasir</option>
        </select>
        <?php if ($isSelf): ?>
          <input type="hidden" name="group" value="owner">
          <p class="hint">Role akun sendiri tidak dapat diubah.</p>
        <?php endif; ?>
      </div>

      <div>
        <label class="label" for="password">Password Baru <span class="font-normal text-muted-foreground">(opsional)</span></label>
        <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" class="input">
        <p class="hint">Biarkan kosong jika tidak ingin mengganti password. Minimal 8 karakter.</p>
      </div>

      <div class="rounded-lg border border-border bg-muted/40 p-4">
        <div class="flex items-start justify-between gap-4">
          <div>
            <p class="text-sm font-medium text-foreground">Status akun</p>
            <p class="mt-0.5 text-xs text-muted-foreground">Akun nonaktif tidak dapat login ke sistem.</p>
          </div>
          <div class="flex items-center gap-2">
            <?php if ($isSelf): ?>
              <input type="hidden" name="active" value="1">
              <input type="checkbox" checked disabled class="size-4 rounded border-input text-primary focus:ring-ring">
              <span class="text-sm font-medium text-foreground">Aktif</span>
            <?php else: ?>
              <input type="hidden" name="active" value="0">
              <input id="active" name="active" type="checkbox" value="1" <?= $isActive ? 'checked' : '' ?>
                     class="size-4 rounded border-input text-primary focus:ring-ring">
              <label for="active" class="text-sm font-medium text-foreground">Aktif</label>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2 border-t border-border pt-5">
      <button type="submit" class="btn btn-primary">
        <?= ui('icon', ['name' => 'check', 'class' => 'size-4']) ?>
        Simpan Perubahan
      </button>
      <a href="/users" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
