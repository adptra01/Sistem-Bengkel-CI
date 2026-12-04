<!doctype html>
<html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#111}
h1{font-size:20px;margin:0} table{width:100%;border-collapse:collapse} th,td{border:1px solid #ddd;padding:6px} th{background:#f5f5f5;text-align:left}
.right{text-align:right} .muted{color:#555}
</style></head><body>
<h1>Invoice <?= esc($inv->invoice_number) ?></h1>
<div class="muted">Tanggal: <?= esc($inv->invoice_date) ?> | Status: <?= esc($inv->status) ?></div>
<p><strong>Pelanggan:</strong> <?= esc($inv->customer_display_name ?: 'Pelanggan Umum') ?><br><strong>Kendaraan:</strong> <?= esc($inv->vehicle_display_plate ?: 'Tanpa kendaraan') ?></p>
<table><thead><tr><th>Item</th><th>Tipe</th><th>Qty</th><th class="right">Harga</th><th class="right">Subtotal</th></tr></thead><tbody>
<?php foreach($items as $it): ?><tr><td><?= esc($it->name) ?></td><td><?= esc($it->item_type) ?></td><td class="right"><?= esc($it->qty) ?></td><td class="right">Rp <?= number_format((float)$it->price,0,',','.') ?></td><td class="right">Rp <?= number_format((float)$it->subtotal,0,',','.') ?></td></tr><?php endforeach; ?>
</tbody></table>
<p class="right"><strong>Total: Rp <?= number_format((float)$inv->total,0,',','.') ?></strong><br>Dibayar: Rp <?= number_format((float)$inv->paid_amount,0,',','.') ?><br>Sisa: Rp <?= number_format(max(0,(float)$inv->total-(float)$inv->paid_amount),0,',','.') ?></p>
<?php if(!empty($payments)): ?><h3>Pembayaran</h3><table><thead><tr><th>Tanggal</th><th>Metode</th><th class="right">Jumlah</th></tr></thead><tbody><?php foreach($payments as $p): ?><tr><td><?= esc($p->payment_date) ?></td><td><?= esc($p->method) ?></td><td class="right">Rp <?= number_format((float)$p->amount,0,',','.') ?></td></tr><?php endforeach; ?></tbody></table><?php endif; ?>
</body></html>
