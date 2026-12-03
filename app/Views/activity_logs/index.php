<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="bg-white rounded shadow p-4 mb-4">
  <form method="get" action="/activity-logs" class="flex flex-wrap gap-3 items-end">
    <div>
      <label class="block text-sm text-slate-600 mb-1">Action</label>
      <select name="action" class="border rounded px-3 py-2 min-w-[180px]">
        <option value="">Semua Action</option>
        <?php foreach ($actions as $opt): ?>
          <option value="<?= esc($opt) ?>" <?= $action === $opt ? 'selected' : '' ?>><?= esc($opt) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="block text-sm text-slate-600 mb-1">Entity Type</label>
      <select name="entity_type" class="border rounded px-3 py-2 min-w-[180px]">
        <option value="">Semua Entity</option>
        <?php foreach ($entityTypes as $opt): ?>
          <option value="<?= esc($opt) ?>" <?= $entityType === $opt ? 'selected' : '' ?>><?= esc($opt) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded hover:bg-slate-700">Filter</button>
    <a href="/activity-logs" class="px-4 py-2 rounded border border-slate-300 hover:bg-slate-50">Reset</a>
  </form>
</div>

<div class="bg-white rounded shadow p-4">
  <h2 class="font-semibold mb-3">Activity Log</h2>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead>
        <tr class="text-left border-b">
          <th class="py-2">Waktu</th>
          <th class="py-2">User</th>
          <th class="py-2">Action</th>
          <th class="py-2">Entity</th>
          <th class="py-2">Deskripsi</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($logs as $log): ?>
        <tr class="border-b align-top">
          <td class="py-2 whitespace-nowrap"><?= esc($log->created_at ? date('d-m-Y H:i', strtotime($log->created_at)) : '-') ?></td>
          <td class="py-2"><?= esc($log->user_name ?? ('User #' . ($log->user_id ?? '-'))) ?></td>
          <td class="py-2"><?= esc($log->action ?? '-') ?></td>
          <td class="py-2">
            <?= esc($log->entity_type ?? '-') ?>
            <?php if (! empty($log->entity_id)): ?>
              #<?= esc((string) $log->entity_id) ?>
            <?php endif; ?>
          </td>
          <td class="py-2"><?= esc($log->description ?? '-') ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($logs)): ?>
        <tr><td colspan="5" class="py-2 text-slate-500">Belum ada activity log.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="mt-4">
    <?= $pager->links('default', 'default_full') ?>
  </div>
</div>

<?= $this->endSection() ?>
