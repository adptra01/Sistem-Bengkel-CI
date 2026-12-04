<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="bg-white p-4 rounded shadow max-w-xl">
  <h2 class="font-semibold mb-3">Buat Invoice dari Work Order</h2>
  <form method="post" action="/invoices"><?= csrf_field() ?><input type="hidden" name="request_token" value="<?= bin2hex(random_bytes(16)) ?>">
    <label class="block text-sm mb-1">Work Order (Completed)</label>
    <select name="work_order_id" class="border rounded w-full p-2 mb-4" required><option value="">Pilih WO</option><?php foreach($workOrders as $wo): ?><option value="<?= $wo->id ?>"><?= esc($wo->wo_number) ?> - <?= esc($wo->customer_display_name ?: 'Pelanggan Umum') ?></option><?php endforeach; ?></select>
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Buat Invoice</button>
  </form>
</div>
<?= $this->endSection() ?>
