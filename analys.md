Asumsi Proyek (Small-Medium Workshop)
Skala bengkel: Kecil-menengah, 1–2 lokasi, beberapa mekanik, kasir, dan 1 pemilik. Tidak multi-cabang dengan sinkronisasi real-time di tahap awal (Asumsi).
Pengguna sistem: Hanya Owner (Pemilik) dan Kasir yang login; Mekanik/Gudang tidak perlu login di MVP (Asumsi).
Data awal: Pengembangan dari nol tanpa data nyata – data awal (master customers, parts, dsb.) dapat di-seed/import manual CSV.
Proses bisnis: Transaksi sederhana (cash/kartu debit). Tidak ada modul akuntansi terperinci, ecommerce, atau integrasi pihak ketiga.
Stok & transaksi: Stok dihitung dengan ledger (masuk/keluar), tidak boleh negatif; riwayat pelayanan kendaraan disimpan; estimasi/WO belum mengurangi stok sampai finalisasi.
Catatan: Bagian yang bergantung asumsi (skala bengkel, pengguna login, dsb.) ditandai di atas. Seluruh rencana berikut mengacu pada konteks ini.

1. Kebutuhan Lapangan
Pemilik bengkel: Butuh laporan ringkasan keuangan/penjualan harian, stok barang, omset jasa, dan riwayat kunjungan kendaraan pelanggan. Harus bisa melihat riwayat servis per kendaraan/pelanggan, dan stok sparepart tanpa pencatatan manual hilang.
Kasir: Butuh antarmuka untuk input transaksi penjualan barang/jasa, pembuatan work order atau estimasi service, serta pencetakan nota/invoice. Juga perlu cek/penyesuaian stok saat melayani atau menerima barang dari supplier.
Mekanik/Gudang (tidak login): Menyerahkan catatan parts yang digunakan; permintaan penarikan suku cadang dicatat oleh kasir. Masalah umum: stok tak tercatat atau transaksi belum masuk sistem, rekonsiliasi manual. Sistem harus mencegah stok minus dengan validasi stok saat stock-out.
Masalah umum di bengkel kecil: sering kehilangan riwayat servis kendaraan (stiker servis tidak tercatat), perhitungan stok manual sehingga mudah salah, pelanggan/kendaraan sulit dilacak kunjungannya, dan pembukuan terpisah (excel/catatan kertas). Sistem harus mengisi kekosongan tersebut.

2. Alur Kerja (Workflow End-to-End)
Pelanggan datang: Kasir/owner mencari data pelanggan (nama/nomor HP) atau buat baru (Asumsi data pelanggan minimal: nama, HP). Tambahkan kendaraan terkait (merk, tipe, nomor polisi).
Pembuatan Estimasi/WO: Kasir membuat Work Order atau faktur: pilih jenis jasa (service rutin, perbaikan), tambahkan sparepart yang diperkirakan diperlukan. Data ini hanya estimasi awal – stok belum dikurangi (Asumsi: WO finalisasi, baru kurangi stok).
Pengerjaan oleh mekanik: Mekanik mengambil parts dari gudang; kasir mencatat keluarnya stok via transaksi stock-out (Inventory Service). Stok otomatis dikurangi. WO ditandai selesai jika semua pekerjaan done. Jika parts tidak tersedia, kasir melakukan stok-in dari supplier.
Penjualan & Pembayaran: Setelah service selesai, kasir buat Invoice akhir untuk pelanggan: items = jasa + parts yang digunakan. Total dihitung, payment dicatat (cash/kartu). Invoice dicetak (PDF/print nota). Pada saat finalisasi invoice, bila belum dikurangi, kurangi stok parts yang terpakai. (Pastikan satu titik mutasi stok – contoh: stok sudah dikurangi saat stock-out saat WO, jadi tidak dikurangi lagi saat invoice, kecuali ada parts baru yang tiba).
Riwayat & Laporan: Sistem menyimpan setiap transaksi (WO, invoice, pembayaran) dan mutasi stok. Pemilik dapat melihat riwayat servis per kendaraan/pelanggan. Laporan stok (sisa/masuk/keluar), penjualan harian, buku besar sederhana disediakan. Data pelanggan dan kendaraan dapat ditampilkan untuk pelacakan kunjungan berikutnya.
Catatan Teknis: Pada setiap langkah mutasi stok atau transaksi penting (membuat invoice, pembayaran), gunakan transaksi basis data ($db->transStart() / transComplete()) agar atomic dan mencegah duplikasi. Validasi agar stok tak negatif diterapkan di InventoryService. Draft WO tidak mengurangi stok (hanya reserve manual jika perlu, tapi fitur reservasi stok kompleks tidak diimplementasikan MVP).

3. Modul & Output (CI4)
Master Data:
Pelanggan (customers): tabel soft-delete dengan kolom deleted_at. CRUD (tambah/ubah/hapus) di controller CustomerController.
Kendaraan (vehicles): terhubung ke pelanggan (FK). Kolom (plat, merk, tipe). Soft-delete.
Sparepart (parts): stok awal, harga, deskripsi. Soft-delete.
Jasa (services): daftar jenis layanan/jasa (nama, harga/jam). Soft-delete.
Supplier (suppliers): data suplier barang (nama, kontak). Soft-delete.
(Implementasikan $useSoftDeletes = true pada model CI4 untuk tabel-tabel master relevan.)
Work Order / Estimasi:
Tabel: work_orders (id, customer_id, vehicle_id, tanggal, status, catatan), relasi ke work_order_items (jasa) dan work_order_parts (sparepart). Draft diisi oleh kasir sebelum pengerjaan. Halaman buat/edit WO memungkinkan menambah baris jasa dan sparepart (Dynamic Row via Alpine.js/HTMX). (Tidak mengurangi stok sampai final).
Output: Layar WO list (pending/selesai), detail WO (cetak alternatif PDF estimasi jika perlu).
Inventory / Stok:
Tabel: inventory_transactions (tipe masuk/keluar/adjustment, tanggal, keterangan, qty, part_id, related_id). Ini berisi mutasi stok.
Logika: InventoryService mengurusi stock-in (dari pembelian), stock-out (ke WO/penjualan), dan penyesuaian. Saat stok-out, cek ketersediaan, rollback jika negatif. Transaksi DB untuk memastikan konsistensi.
Output: Halaman form Penambahan Stok (dari supplier) dan Pengeluaran Stok (konfirmasi WO), plus laporan stok saat ini dan histori mutasi (filter per part, tanggal). Ekspor CSV/Excel.
Penjualan / Invoice:
Tabel: invoices (id, tanggal, total, customer_id, vehicle_id, status_bayar) dan invoice_items (tipe = jasa/part, item_id, qty, harga).
Logika: Setelah WO selesai, kasir membuat invoice final. Harga jasa ditambahkan ke total. Jika parts yang dipakai belum dikurangi, kurangi stok di sini. Gunakan transaksi DB untuk lengkap semua update (stok, penjualan, perubahan status).
Output: Form Invoice POS (pilih WO/entry manual jasa, part). Cetak nota/faktur ke printer (gunakan template HTML).
Pembayaran:
Tabel: payments (id, invoice_id, amount, metode, tanggal).
Logika: Setelah pembayaran, status invoice berubah lunas. Jika ada pelunasan sebagian di depan, catat partial payment.
Output: Halaman input pembayaran untuk invoice, laporan piutang (jika ada).
Laporan & Dashboard:
Ringkasan keuangan harian (total penjualan, laba kasir). Laporan dasar: penjualan per periode, daftar piutang, stok minimum.
Ekspor laporan ke Excel/CSV via PhpOffice\PhpSpreadsheet (lihat Paket).
Cetak invoice/estimasi/PO ke PDF menggunakan Dompdf\Dompdf (membuat view HTML lalu render PDF). Template sederhana (header bengkel, detail item, footer catatan). Pastikan opsi printer-friendly (lebar kertas struk/A4).
User & Role Management:
Tabel: Shield menyediakan users, auth_identities, auth_logins, auth_token_logins, auth_remember_tokens, auth_groups_users, auth_permissions_users (setelah migrasi Shield). Secara bawaan, nama tabel ini dapat disesuaikan di app/Config/Auth.php. (Tidak perlu buat manual – jalankan php spark migrate --all setelah shield:install).
Role owner dan cashier didefinisikan di konfigurasi Shield (grup pengguna); pivot auth_groups_users mengasosiasi user ke grup. Permissions tambahan umumnya tidak diperlukan awalnya, cukup filter berbasis grup (kasir tidak bisa akses manajemen pengguna/setting). Bypass fitur register umum (disable pendaftaran publik). Password & session dikelola Shield (hashing bawaan, cookie/session CI4).
Output: Halaman manajemen user (oleh pemilik): buat user baru, atur grup (owner/cashier). Filterkan rute/menu menggunakan filter('role:owner') atau custom Shield filter di app/Config/Filters.php.
4. Rekomendasi Package/Library CI4
Framework CI4: codeigniter4/framework (versi ^4.7) – target PHP >= 8.2. Laravel Eloquent/spatie tidak diperlukan. Gunakan spark CLI untuk buat migration, seeder, dll.
Autentikasi & Otorisasi: codeigniter4/shield – paket resmi untuk auth CI4, mendukung session login, CSR, reset password, dsb. Shield menyertakan konsep groups (dapat dipakai sebagai roles “owner”/“cashier”) serta permissions granular (jika dibutuhkan). Default migrasi Shield membuat tabel user dan pivot untuk group/permission. Konfig app/Config/Auth.php atur nama tabel dan grup; gunakan filter bawaan (auth dan role:owner) untuk membatasi akses. (Membutuhkan PHP >=8.2.)
PDF/Invoice: dompdf/dompdf – library HTML-to-PDF populer. Install via Composer (composer require dompdf/dompdf). Dompdf dapat memproses template view CI4 (HTML+CSS) menjadi PDF faktur/nota. Persyaratan: PHP ≥7.1, ekstensi DOM, MBString, GD, dan library font/svg. Cukup ringan untuk layout sederhana; implementasikan di Service/Helper untuk output PDF (misalnya InvoicePdfService).
Excel/CSV Export: phpoffice/phpspreadsheet – library PHP unggulan untuk baca/tulis spreadsheet (XLSX, CSV). Versi terbaru memerlukan PHP ≥8.2 (sesuai CI4). Install via Composer. Gunakan untuk ekspor laporan stok/penjualan ke file Excel atau CSV. Untuk import awal stok/dataset, juga bisa pakai PhpSpreadsheet (atau fungsi native PHP untuk CSV jika data sederhana).
Audit/Logging: Opsi: tatter/audits – library komunitas untuk log operasi Model CI4. Versi 1.x kompatibel CI4 (v1.1.3, PHP 7.4+). Jika dipasang, dapat otomatis mencatat insert/update/delete model (menghasilkan tabel audits). Namun untuk kebutuhan sederhana, cukup implementasi manual: panggil log_message() bawaan CI4 atau simpan ke tabel custom activity_logs di App\Models pada Service tertentu (mis. simpan event penting: pembuatan invoice, stok out). Pilih tatter/audits jika butuh log objek siap pakai; khususnya bisa dicoba di modul WO/Invoice. Jika belum perlu, lewati dulu (Asumsi MVP minimal).
Upload/Media: CI4 UploadedFile handling bawaan (no extra package). Untuk foto kendaraan atau bukti, cukup $this->request->getFile('photo') + validasi (is_image, max size) dan simpan ke writable/uploads. Simpan path di DB. Pastikan CORS/CSP dan validasi tipe file agar aman. (Library pihak ketiga image manager tidak diperlukan untuk MVP.)
Frontend: Views CI4 + Tailwind CSS (stilihan utilitas sederhana) untuk layout form dan tabel. Opsional gunakan Alpine.js untuk interaktivitas ringan (tambah baris sparepart/jasa pada form invoice/WO) tanpa heavy framework. Hindari generator admin (QuickAdmin, Voyager, dsb) agar UI tetap custom sesua kebutuhan.
Debug/Dev: Aktifkan CodeIgniter Debug Toolbar di lingkungan development (CI_ENVIRONMENT) untuk profiling, query log, dsb. Gunakan log_message() dan $this->logger CI4 untuk pencatatan masalah runtime. PHPUnit sudah tersedia lewat vendor/bin/phpunit atau php spark test – siapkan test untuk service/transaksi kritis (mis. alur WO→Invoice→pembayaran, mutasi stok). CI4 menyediakan Model Factories dan Seeder untuk uji data.
Catatan: Semua paket di atas sudah dapat diverifikasi via Packagist/GitHub terkini (ver. tanggal 2026-12-03). Hanya gunakan versi stabil: CI4 ^4.7, Shield ^1.1, Dompdf ~v3.x, PhpSpreadsheet latest. Contoh perintah Composer: composer require codeigniter4/shield:^1.1 dompdf/dompdf phpoffice/phpspreadsheet tatter/audits.

5. Anti Over-Engineering & Arsitektur
Modular Monolith (CI4): Terapkan struktur App/Models, App/Controllers, App/Services, App/Views. Buat kelas Service (bukan controller) untuk logika bisnis inti: WorkOrderService, InventoryService, InvoiceService, PaymentService. Controller hanya panggil service ini dan load view. Simpan skema DB dengan migrations di App/Database/Migrations agar konsisten tim.
Transaksi DB & Idempotensi: Bungkus operasi multi-step (stok keluar + update WO status + buat invoice) dalam DB transaction ($db->transBegin() … transCommit()). Gunakan lock/baris kondisi (SELECT … FOR UPDATE atau cek versi jikalau supported) saat mengurangi stok untuk mencegah race. Pastikan jika request HTTP dobel, tidak menggandakan invoice atau stok (-ganda). Kunci alternatif sederhana: cek status invoice sebelum commit, serta simpan flag di tabel.
Sederhana & Prioritas MVP: Hindari fitur di luar scope awal: Integrasi e-commerce (tokopedia/website), accounting lengkap (GL, Neraca), multi-cabang real-time sinkron (sync nanti). Notifikasi SMS/WA atau modul CRM loyalty dapat ditunda. Fokus antarmuka web sederhana.
Keamanan: Gunakan HTTPS dan password hashing CI4 (Shield sudah), validasi input ketat untuk menghindari SQL injection/XSS. Batasi upload ukuran file.
Backup dan Queue: Tidak perlu queue/job queue di tahap ini. Jadwalkan cron backup harian DB (e.g. mysqldump) dan folder writable/uploads.
Dokumentasi & Testing: Dokumentasikan API/endpoint jika buat API (opsional). Buat basic acceptance criteria: transaksi WO → invoice berhasil tanpa error, stok sesuai laporan, role filter berjalan.
6. Rencana Implementasi (4 Sprint × 2 Minggu CI4)
Sprint 1 – Setup & Master Data:
Setup CI4: buat project baru (CI4^4.7), konfigurasi baseURL, database. Pasang Composer: codeigniter4/shield. Jalankan spark shield:install (migrasi auth).
Konfigurasi Auth: atur Auth.php config (nonaktifkan registrasi publik, definisikan grup owner dan cashier). Filterkan rute/menu. Buat user pertama (owner) via CLI php spark shield:user create.
Migrasi & Model: buat migrations (spark make:migration) untuk tabel: customers, vehicles, parts, services, suppliers (lengkapi field, FK, timestamp, soft deletes). Jalankan migrate. Buat Model CI4 (CustomerModel, dsb.) set $useSoftDeletes = true.
CRUD Views: Buat Controller & View (Blade-like PHP) untuk manajemen master: list, create/edit form, delete (soft). Owner bisa akses semua CRUD; Kasir hanya lihat (Asumsi).
Sprint 2 – Inventory & Stok:
Database: tabel inventory_transactions, kolom (id, part_id, type[IN/OUT/ADJ], qty, note, created_at).
Logic Service: InventoryService dengan method stockIn(), stockOut(), adjustStock(), yang menggunakan DB transaction dan cek stok (barang larang negatif). Panggil service ini dari controller stok (contoh: terima barang baru, keluar barang).
Antarmuka: Buat halaman Stok Masuk (bisa select supplier + pilih part + qty) dan Stok Keluar (dari WO). Tampilkan laporan stok: tabel stok saat ini (JOIN parts). Tambahkan fitur ekspor CSV/Excel via PhpSpreadsheet.
Sprint 3 – Work Order & Invoice:
Database: tabel work_orders, work_order_services (id, wo_id, service_id, qty, price), work_order_parts (id, wo_id, part_id, qty, price), plus tabel invoices dan invoice_items (mirip, item bisa jasa/part).
Logic Service: WorkOrderService: membuat WO, mengupdate status. InvoiceService: ambil data WO, hitung total, simpan invoice_items. Saat finalize, panggil InventoryService->stockOut() untuk setiap part yang digunakan di WO (jika belum). Semua dalam 1 transaksi DB ($db->transStart/Complete).
UI & Cetak: Halaman Buat/Edit WO: tambah baris jasa/sparepart dengan form dinamis (Alpine.js). WO dijadikan Pending sampai selesai. Halaman Buat Invoice dari WO: tampilkan ringkasan WO, tombol Finalize & Print. Menggunakan Dompdf untuk generate PDF nota (buat view HTML, lalu $dompdf->stream() ke browser).
Sprint 4 – Pembayaran & Laporan:
Database: tabel payments (invoice_id, amount, date). Update invoices.status.
Pembayaran: Halaman entry pembayaran (input invoice ID, bayaran). Service PaymentService menambah record, ubah status invoice.
Dashboard/Laporan: Buat halaman Dashboard owner: total penjualan hari ini (kasir/orang lain), stok menipis (threshold), histori terakhir (invoice terbaru). Laporan detail: Penjualan per periode, rekap stok (gunakan PhpSpreadsheet untuk export Excel).
Audit Log: Integrasikan tatter/audits atau buat event log minimal: di akhir WorkOrderService, InventoryService, dan InvoiceService, simpan log ke tabel activity_logs (akuntabilitas). Misalnya catat “Invoice #123 bayar” dengan timestamp dan user. Ini membantu audit trail tanpa kompleks.
Referensi (Update CI4 – Diverifikasi 3 Des 2026)
CodeIgniter 4.7.x – PHP ^8.2, minimal ekstensi intl, mbstring.
CodeIgniter Shield (codeigniter4/shield) – Auth & Role/Permission CI4; butuh PHP ^8.2. Group owner/cashier diatur di config.
Dompdf (dompdf/dompdf) – PDF generator, butuh ekstensi PHP DOM, MBString, GD.
PhpSpreadsheet (phpoffice/phpspreadsheet) – Export Excel/CSV; butuh PHP ^8.2.
Tatter Audits (tatter/audits) – Log perubahan model (CI4). v1.1.3 (PHP ≥7.4).
CodeIgniter Debug Toolbar & Logger – bawaan CI4 (aktif di dev mode). PHPUnit (CI4 skeleton) untuk testing.
(Semua paket di atas dicek versi terakhir per 3 Des 2026. Tidak ada paket yang mengklaim dukungan CI4 selain yang disebut. Tidak ada penggunaan versi non-stabil atau rentang PHP spekulatif.)