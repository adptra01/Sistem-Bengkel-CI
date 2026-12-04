<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto">
  <div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Activity Log</h1>
    <p class="text-sm text-slate-500 mt-0.5">Jejak aktivitas pengguna dan perubahan data.</p>
  </div>
  <form method="get" action="/activity-logs" class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 mb-4 flex flex-wrap gap-3 items-end">
    <div>
      <label class="block text-sm font-medium text-slate-700 mb-1.5">Action</label>
      <select name="action" class="rounded-md border border-slate-300 px-3 py-2 text-sm min-w-[180px] focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500">
        <option value="">Semua Action</option>
        <?php foreach ($actions as $opt): ?><option value="<?= esc($opt) ?>" <?= $action === $opt ? 'selected' : '' ?>><?= esc($opt) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="block text-sm font-medium text-slate-700 mb-1.5">Entity Type</label>
      <select name="entity_type" class="rounded-md border border-slate-300 px-3 py-2 text-sm min-w-[180px] focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-500">
        <option value="">Semua Entity</option>
        <?php foreach ($entityTypes as $opt): ?><option value="<?= esc($opt) ?>" <?= $entityType === $opt ? 'selected' : '' ?>><?= esc($opt) ?></option><?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="px-4 py-2 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">Filter</button>
    <a href="/activity-logs" class="px-4 py-2 rounded-md border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">Reset</a>
  </form>
  <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600"><tr>
          <th class="text-left font-medium px-5 py-3">Waktu</th>
          <th class="text-left font-medium px-4 py-3">User</th>
          <th class="text-left font-medium px-4 py-3">Action</th>
          <th class="text-left font-medium px-4 py-3">Entity</th>
          <th class="text-left font-medium px-5 py-3">Deskripsi</th>
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
        <?php foreach ($logs as $log): ?>
          <tr class="hover:bg-slate-50/60 align-top">
            <td class="px-5 py-3 whitespace-nowrap text-slate-600"><?= esc($log->created_at ? date('d-m-Y H:i', strtotime($log->created_at)) : '-') ?></td>
            <td class="px-4 py-3 text-slate-700"><?= esc($log->user_name ?? ('User #' . ($log->user_id ?? '-'))) ?></td>
            <td class="px-4 py-3"><span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-700"><?= esc($log->action ?? '-') ?></span></td>
            <td class="px-4 py-3 text-slate-600"><?= esc($log->entity_type ?? '-') ?><?php if (! empty($log->entity_id)): ?> #<?= esc((string) $log->entity_id) ?><?php endif; ?></td>
            <td class="px-5 py-3 text-slate-500"><?= esc($log->description ?? '-') ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($logs)): ?><tr><td colspan="5" class="px-5 py-12 text-center text-slate-500">Belum ada activity log.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
    <div class="px-5 py-4 border-t border-slate-100"><?= $pager->links('default', 'default_full') ?></div>
  </div>
</div>
<?= $this->endSection() ?>
