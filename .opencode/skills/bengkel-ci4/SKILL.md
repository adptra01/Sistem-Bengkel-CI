---
name: bengkel-ci4
description: Aturan domain dan konvensi proyek Sistem Bengkel CI4. Gunakan setiap kali mengerjakan fitur, migrasi, service, controller, view, atau tes di repo ini. Mencakup alur Work Order, ledger stok, invoice, pembayaran, role Owner/Kasir, testing, dan batas scope.
---

# Sistem Bengkel CI4 — Project Skill

## 1. Sumber Kebenaran

- `analys.md` adalah sumber kebutuhan. Jangan menambah fitur di luar dokumen.
- Gunakan skill `ci4` untuk detail framework dan `ci4-shield` untuk autentikasi/otorisasi.
- Jika saran generik bertentangan dengan skill ini, ikuti skill ini.
- Jika ada ambiguitas, pilih interpretasi paling masuk akal, catat asumsinya, dan jangan diam-diam menambah scope.

## 2. Stack dan Perintah

- PHP 8.2+, CodeIgniter 4.7, MySQL 8 / MariaDB 10.6+ (InnoDB), Shield 1.1, Dompdf, PhpSpreadsheet, Tailwind CSS, Alpine.js, PHPUnit.
- Struktur: `app/Controllers`, `app/Models`, `app/Services`, `app/Views`, `app/Filters`, `app/Database/Migrations`, `app/Database/Seeds`.
- Perintah: `php spark serve`, `php spark migrate`, `php spark db:seed`, `php spark routes`, `vendor/bin/phpunit` (atau `php spark test`).
- Konfigurasi environment lewat `.env`; debug toolbar hanya di development.

## 3. Aturan Arsitektur

- Controller hanya menangani HTTP: validasi input, panggil service, kembalikan view/redirect. Tidak ada SQL, mutasi stok, atau logika bisnis di controller.
- Service menampung logika bisnis dan transaksi DB: `WorkOrderService`, `InventoryService`, `InvoiceService`, `PaymentService`, `ReportService`, `ActivityLogService`, `DocumentService`.
- Model hanya akses data: `$allowedFields`, `$useTimestamps`, `$useSoftDeletes` untuk master. Bukan ORM; jangan pakai pola Eloquent/Laravel.
- View hanya presentasi: `esc()` untuk output, layout/partial, Tailwind, Alpine untuk baris dinamis. Tidak ada query DB di view.
- Selalu `return view(...)` dan `return redirect()->...`; jangan `echo view()`.
- CI4 tidak punya `whereNull()`; gunakan `->where('kolom IS NULL')`.
- Jangan menaruh harga, total, atau stok dalam session; hitung dari database.

## 4. Invariant Stok

- `inventory_transactions` adalah ledger immutable. Setiap mutasi menghasilkan satu baris: `part_id`, `type` (`IN`/`OUT`/`ADJ`), `qty` bertanda, `stock_after`, `supplier_id` (untuk IN), `reference_type`, `reference_id`, `note`, `transaction_date`, `created_by`.
- `parts.stock_qty` adalah cache stok saat ini. Update harus satu transaksi dengan ledger.
- Invariant: `parts.stock_qty = SUM(inventory_transactions.qty)` per part. Sediakan tes/rekonsiliasi.
- Stok tidak boleh negatif. Lock baris part (`SELECT ... FOR UPDATE`) atau gunakan `UPDATE parts SET stock_qty = stock_qty - ? WHERE id = ? AND stock_qty >= ?`; periksa affected rows; rollback jika gagal.
- Semua mutasi stok hanya lewat `InventoryService`: `stockIn`, `stockOutForWorkOrderPart`, `stockOutForInvoice`, `adjustStock`.
- Stock-in: supplier, qty > 0, catatan; buat ledger IN.
- Stock-out: input qty > 0; ledger menyimpan qty negatif; cek ketersediaan; update `work_order_parts.qty_issued` untuk pengeluaran dari WO.
- Penyesuaian: hanya Owner; qty bertanda, alasan wajib; tidak boleh membuat stok negatif.
- Part baru dengan stok awal > 0: buat part + ledger IN "stok awal" dalam satu transaksi.
- Tidak ada fitur reservasi. Draft/pending WO tidak mengurangi stok.

## 5. Invariant Work Order dan Invoice

- Status WO: `draft`, `pending`, `completed`, `invoiced`, `cancelled`.
  - `draft → pending`: pekerjaan dimulai; stock-out boleh; belum boleh invoice.
  - `pending → completed`: pekerjaan selesai; baris dikunci; invoice boleh dibuat.
  - `completed → invoiced`: invoice final; tidak ada edit.
  - `draft/pending → cancelled` hanya jika `qty_issued = 0`. Jika sudah ada stok keluar, WO tidak boleh dibatalkan; lanjutkan ke invoice atau lakukan penyesuaian oleh Owner.
- `work_order_parts.qty_issued` mencatat jumlah kumulatif yang sudah dikeluarkan (0..qty). Stock-out parsial diperbolehkan.
- Invoice dari WO:
  - Satu invoice per WO: unique `invoices.work_order_id`.
  - Lock baris WO; pastikan status `completed` dan belum ada invoice.
  - Untuk setiap part WO dengan `qty_issued < qty`, keluarkan sisanya lewat `InventoryService`; lalu buat invoice item dengan snapshot nama, harga, qty.
  - Jangan mengurangi part yang sudah dikeluarkan. Jangan mengizinkan menghapus baris yang stoknya sudah keluar.
  - Part tambahan saat invoice boleh; keluarkan stoknya saat finalisasi.
  - Ubah status WO menjadi `invoiced` dalam transaksi yang sama.
- Invoice manual (tanpa WO): buat invoice + item; keluarkan stok part saat finalisasi.
- Total invoice: `total = SUM(invoice_items.subtotal)`; `subtotal = qty * price`. Simpan snapshot; perubahan harga master tidak boleh mengubah histori.
- Status bayar: `unpaid`, `partial`, `paid`; `paid_amount = SUM(payments.amount)`. Validasi amount > 0 dan <= sisa tagihan. Overpayment/kembalian tidak didukung.
- Pembayaran: lock invoice, insert payment, update `paid_amount`/status dalam satu transaksi.
- Idempotensi:
  - Unique `invoices.work_order_id`.
  - Unique `request_token` pada invoice dan payment; token hidden per form; tangkap duplicate key dan tampilkan data yang sudah ada.
  - POST/Redirect/GET; disable tombol submit setelah diklik.
  - Operasi multi-step dalam `transBegin`/`transCommit`/`transRollback`; lock baris dengan urutan konsisten (part ID ascending) untuk menghindari deadlock.
- Nomor dokumen: `WO-YYYYMMDD-####`, `INV-YYYYMMDD-####` lewat tabel `document_sequences` dengan row lock, dibuat di dalam transaksi.
- Catat activity log untuk event penting: `wo.create`, `wo.status`, `stock.in`, `stock.out`, `stock.adjust`, `invoice.create`, `payment.create`, `user.group`.

## 6. Role dan Hak Akses

- **Owner**: semua modul, CRUD master, penyesuaian stok, laporan, manajemen user, activity log.
- **Kasir**: tambah/ubah pelanggan dan kendaraan; tidak boleh hapus; sparepart/jasa/supplier hanya baca; buat/edit WO, ubah status, stock-out; invoice/payment; stok masuk/keluar; tidak boleh penyesuaian stok; tidak boleh laporan keuangan/user/log.
- Mekanik/Gudang tidak login; pencatatan dilakukan Kasir.
- Gunakan filter Shield `session` dan `group:owner` / `group:cashier`; sembunyikan menu; jangan andalkan hiding di client.
- Registrasi publik dinonaktifkan; user dibuat oleh Owner. Password dikelola Shield.

## 7. Master Data

- Soft delete: `customers`, `vehicles`, `parts`, `services`, `suppliers`; gunakan `withDeleted()` untuk histori.
- Keunikan plat aktif divalidasi di aplikasi (soft delete menyulitkan unique index).
- Master yang dihapus tidak boleh dipilih untuk baris baru; histori tetap tampil.
- Pelanggan minimal: nama, HP. Kendaraan: plat, merk, tipe. Part: nama, harga jual, `stock_qty`, `min_stock`, deskripsi. Jasa: nama, harga, deskripsi. Supplier: nama, kontak.
- Jangan menambah alamat, foto, atau field PO tanpa permintaan eksplisit.

## 8. Konvensi UI

- Layout sidebar/topbar, menu berdasarkan role, Tailwind, desktop-first namun responsif.
- Mata uang IDR, tanggal `dd-mm-yyyy`, timezone `Asia/Jakarta`.
- Baris dinamis WO/invoice dengan Alpine: tambah/hapus, harga otomatis dari master, hitung subtotal/total.
- Badge status, flash message, error validasi inline, konfirmasi untuk aksi destruktif/final.
- Tabel: pencarian, filter, pagination, empty/error state.
- PDF: Dompdf view `pdf/invoice-a4`, `pdf/receipt-80mm`, `pdf/estimate`; font DejaVu Sans; A4 dan 80mm; tanpa aset remote.
- Excel/CSV: service PhpSpreadsheet; stream download; bersihkan output buffer.
- Tidak ada SPA, admin generator, atau framework JS berat.

## 9. Testing (TDD wajib untuk service)

- Tulis tes gagal dulu, jalankan, implementasi minimal, lalu refactor.
- Tes wajib:
  - Inventory: stock-in, stock-out, stok kurang ditolak, stok negatif ditolak, saldo ledger, adjustment.
  - WO: draft tidak mengurangi stok, stock-out parsial, complete, aturan cancel.
  - Invoice: dari WO hanya mengurangi sisa, tidak double deduction, invoice ganda ditolak, snapshot, total.
  - Payment: partial, full, overpay ditolak, status.
  - Auth: akses route Owner vs Kasir.
  - Idempotency: request token ganda.
- Gunakan `DatabaseTestTrait`/`FeatureTestTrait`; MySQL test DB untuk perilaku `FOR UPDATE`; seeder/factory.
- Jalankan `vendor/bin/phpunit` sebelum menyatakan selesai. Laporkan kegagalan apa adanya.

## 10. Batas Scope — Jangan Tambah

- Modul PO/purchasing, e-commerce, CRM/loyalty, WhatsApp/SMS, akuntansi GL/neraca, multi-cabang/sync, upload foto, pajak, diskon, refund/void, queue/worker, API (kecuali diminta).
- Jangan menambah fitur di luar `analys.md`; jika ambigu, bertanya dan catat asumsi.

## 11. Definition of Done

- Migration + model + service + controller + view + tes.
- `php spark migrate` bersih; tes lulus; akses role terverifikasi.
- Invariant stok dan total invoice/payment konsisten.
- Tidak ada SQL di controller; tidak ada mutasi stok di luar `InventoryService`.
- Activity log tercatat untuk aksi kritis.
- UI dan PDF diperiksa.
