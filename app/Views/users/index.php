<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
  $currentId = (int) (auth()->id() ?? 0);
  $emailOf = static function ($u): string {
      try { return (string) ($u->getEmail() ?? ''); } catch (\Throwable $e) { return ''; }
  };
  $groupsOf = static function ($u): array {
      try { return array_values($u->getGroups() ?? []); } catch (\Throwable $e) { return []; }
  };
?>
<div class="mx-auto max-w-6xl space-y-6">
  <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-foreground">Manajemen User</h1>
      <p class="mt-1 text-sm text-muted-foreground">Kelola akun owner dan kasir, termasuk role, status, dan kata sandi.</p>
    </div>
    <?= ui('button', [
        'href' => '/users/new',
        'label' => 'Tambah User',
        'icon' => 'plus',
        'size' => 'sm',
    ]) ?>
  </div>

  <div class="card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-muted/50 text-muted-foreground">
          <tr>
            <th scope="col" class="px-5 py-3 text-left font-medium">User</th>
            <th scope="col" class="px-4 py-3 text-left font-medium">Email</th>
            <th scope="col" class="px-4 py-3 text-left font-medium">Role</th>
            <th scope="col" class="px-4 py-3 text-left font-medium">Status</th>
            <th scope="col" class="px-5 py-3 text-right font-medium">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-border">
          <?php foreach ($users as $u): ?>
            <?php
              $email  = $emailOf($u);
              $groups = $groupsOf($u);
              $isSelf = (int) $u->id === $currentId;
            ?>
            <tr class="transition-colors hover:bg-muted/50">
              <td class="px-5 py-3">
                <div class="flex items-center gap-3">
                  <?= ui('avatar', ['name' => (string) ($u->username ?? 'U'), 'size' => 'sm']) ?>
                  <div class="min-w-0">
                    <div class="flex items-center gap-2">
                      <span class="truncate font-medium text-foreground"><?= esc($u->username ?? '-') ?></span>
                      <?php if ($isSelf): ?><span class="badge badge-info">Anda</span><?php endif; ?>
                    </div>
                    <div class="text-xs text-muted-foreground">ID #<?= esc((string) $u->id) ?></div>
                  </div>
                </div>
              </td>
              <td class="px-4 py-3 text-muted-foreground"><?= esc($email ?: '-') ?></td>
              <td class="px-4 py-3">
                <span class="badge <?= in_array('owner', $groups, true) ? 'badge-info' : 'badge-secondary' ?> capitalize">
                  <?= esc(implode(', ', $groups) ?: '-') ?>
                </span>
              </td>
              <td class="px-4 py-3">
                <?= ui('badge', [
                    'label' => $u->isBanned() ? 'Nonaktif' : 'Aktif',
                    'variant' => $u->isBanned() ? 'secondary' : 'success',
                    'dot' => true,
                ]) ?>
              </td>
              <td class="px-5 py-3">
                <div class="table-actions">
                  <a href="/users/<?= esc((string) $u->id) ?>/edit" class="table-action">
                    <?= ui('icon', ['name' => 'pencil', 'class' => 'size-3.5']) ?>
                    Edit
                  </a>
                  <?php if (! $isSelf): ?>
                    <form method="post" action="/users/<?= esc((string) $u->id) ?>/delete" onsubmit="return confirm('Hapus user ini? Akun tidak akan bisa login lagi.');">
                      <?= csrf_field() ?>
                      <button type="submit" class="table-action table-action-danger">
                        <?= ui('icon', ['name' => 'trash', 'class' => 'size-3.5']) ?>
                        Hapus
                      </button>
                    </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($users)): ?>
            <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-muted-foreground">Belum ada user.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
