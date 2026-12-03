<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="bg-white rounded shadow p-4">
  <div class="flex justify-between items-center mb-4">
    <h2 class="font-semibold">Daftar User</h2>
    <a href="/users/new" class="bg-slate-800 text-white px-4 py-2 rounded hover:bg-slate-700">Tambah User</a>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead>
        <tr class="text-left border-b">
          <th class="py-2">Username</th>
          <th class="py-2">Email</th>
          <th class="py-2">Group</th>
          <th class="py-2">Status</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($users as $u): ?>
        <?php
          $email = '';
          try { $email = $u->getEmail() ?? ''; } catch (\Throwable $e) { $email = ''; }
          $groups = [];
          try { $groups = $u->getGroups(); } catch (\Throwable $e) { $groups = []; }
        ?>
        <tr class="border-b">
          <td class="py-2"><?= esc($u->username ?? '-') ?></td>
          <td class="py-2"><?= esc($email ?: '-') ?></td>
          <td class="py-2"><?= esc(implode(', ', $groups) ?: '-') ?></td>
          <td class="py-2"><?= ! empty($u->active) ? 'Aktif' : 'Nonaktif' ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($users)): ?>
        <tr><td colspan="4" class="py-2 text-slate-500">Belum ada user.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
