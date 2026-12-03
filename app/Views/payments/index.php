<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="bg-white rounded shadow p-4">
  <div class="flex justify-between items-center mb-4">
    <h2 class="font-semibold">Daftar Pembayaran</h2>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead>
        <tr class="text-left border-b">
          <th class="py-2">Tanggal</th>
          <th class="py-2">No Invoice</th>
          <th class="py-2">Metode</th>
          <th class="py-2">Jumlah</th>
          <th class="py-2">Catatan</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($payments as $payment): ?>
        <?php $date = $payment->payment_date ?: $payment->created_at; ?>
        <tr class="border-b">
          <td class="py-2"><?= esc($date ? date('d-m-Y H:i', strtotime($date)) : '-') ?></td>
          <td class="py-2">
            <?php if (! empty($payment->invoice_id)): ?>
              <a class="text-blue-600 hover:underline" href="/invoices/<?= esc((string) $payment->invoice_id) ?>">
                <?= esc($payment->invoice_number ?? ('#' . $payment->invoice_id)) ?>
              </a>
            <?php else: ?>
              -
            <?php endif; ?>
          </td>
          <td class="py-2"><?= esc(ucfirst((string) $payment->method)) ?></td>
          <td class="py-2">Rp <?= number_format((float) $payment->amount, 0, ',', '.') ?></td>
          <td class="py-2"><?= esc($payment->note ?? '-') ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($payments)): ?>
        <tr><td colspan="5" class="py-2 text-slate-500">Belum ada pembayaran.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
