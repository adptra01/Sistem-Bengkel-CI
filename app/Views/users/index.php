<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="max-w-5xl mx-auto">
  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900">Manajemen User</h1>
      <p class="text-sm text-slate-500 mt-0.5">Kelola akun owner dan kasir.</p>
    </div>
    <a href="/users/new" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
      Tambah User
    </a>
  </div>
  <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600"><tr>
          <th class="text-left font-medium px-5 py-3">Username</th>
          <th class="text-left font-medium px-4 py-3">Email</th>
          <th class="text-left font-medium px-4 py-3">Group</th>
          <th class="text-left font-medium px-5 py-3">Status</th>
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
        <?php foreach ($users as $u): ?>
          <?php
            $email = ''; try { $email = $u->getEmail() ?? ''; } catch (\Throwable $e) { $email = ''; }
            $groups = []; try { $groups = $u->getGroups(); } catch (\Throwable $e) { $groups = []; }
          ?>
          <tr class="hover:bg-slate-50/60">
            <td class="px-5 py-3 font-medium text-slate-900"><?= esc($u->username ?? '-') ?></td>
            <td class="px-4 py-3 text-slate-600"><?= esc($email ?: '-') ?></td>
            <td class="px-4 py-3"><span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 capitalize"><?= esc(implode(', ', $groups) ?: '-') ?></span></td>
            <td class="px-5 py-3"><span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium <?= ! empty($u->active) ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600' ?>"><?= ! empty($u->active) ? 'Aktif' : 'Nonaktif' ?></span></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($users)): ?><tr><td colspan="4" class="px-5 py-12 text-center text-slate-500">Belum ada user.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
