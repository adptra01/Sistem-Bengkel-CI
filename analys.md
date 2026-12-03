```markdown
# Analisis & Rancangan Sistem Informasi Bengkel (CodeIgniter 4)

## Asumsi Proyek
- **Bengkel kecil-menengah:** Misal 1–3 mekanik, 1–2 kasir/admin, 1 pemilik, 1–2 lokasi. *(Asumsi: fokus satu cabang; multi-cabang belum didukung MVP.)*
- **Pengguna:** Hanya pemilik dan kasir. Mekanik/gudang tidak perlu login; mereka hanya menerima work order dan menandai penggunaan suku cadang. *(Asumsi: kasir mencatat semua aktivitas layanan/mekanik.)*
- **Pelayanan:** Pelanggan datang langsung (walk-in), tidak ada booking online pada tahap awal. Pembayaran sebagian hanya jika benar-benar diperlukan *(lebihkan asumsi: pembayaran penuh saat serah terima barang).*
- **Data awal:** Tidak ada migrasi data. Semua master data (pelanggan, kendaraan, barang, jasa, supplier) dimasukkan dari nol.

Semua rancangan berikut dibuat dengan asumsi di atas – bagian yang tergantung asumsi ditandai.

---

## 1. Kebutuhan Lapangan

### MVP (Fokus Utama)
- **Data Pelanggan & Kendaraan:** Daftarkan pelanggan (nama, kontak) dan kendaraan (nomor plat, model, tahun, dll) sebagai entitas utama untuk riwayat. Koneksi kendaraan-ke-pemilik wajib (untuk mobil/motor konsisten terhubung).
- **Data Inventory:** Data sparepart (kode, nama, harga beli/jual, stock). Catatan stok otomatis berkurang saat dipakai dan bertambah saat pembelian. Cek persediaan real-time untuk menghindari kekurangan.
- **Layanan/Jasa:** Data jenis jasa servis (misal “ganti oli”, “engine tune-up”) dengan tarifnya. Jasa tidak berhubungan dengan inventory, tapi harus ada untuk perhitungan biaya tenaga kerja.
- **Work Order / Servis:** Pencatatan tiap job/service: identifikasi kendaraan/pelanggan, buat estimasi (parts + jasa), tetapkan mekanik (hanya nama sebagai label, tanpa login). Setelah mekanik selesai, catat aktual (spare part terpakai, waktu/jasa terpakai).
- **Penjualan (POS) & Invoice:** Menggabungkan penjualan sparepart dan jasa dalam satu nota (invoice) per transaksi. Sistem mencetak invoice/faktur yang mencantumkan rincian part dan jasa. *(Asumsi: satu nota gabungan; solusi agar nota penjualan dan nota servis dibedakan formatnya jika perlu.)*
- **Pembayaran:** Dukungan pembayaran tunai dan transfer (boleh dicatat manual sebagai “non-tunai”). Umumnya transaksi bayar lunas. Pembayaran sebagian hanya jika opsi kredit/utang diizinkan *(fase awal: batasi atau hindari).*
- **Update Riwayat Kendaraan:** Setiap selesai servis, simpan riwayat pada kendaraan (tanggal, pekerjaan, total biaya) untuk referensi berikutnya.
- **Laporan Dasar:** Laporan harian bulanan berupa penjualan (kasir/pengeluaran kas), stok (stok berjalan, stok minimum), dan ringkasan servis (jumlah servis, pendapatan). Juga laporan kendaraan (riwayat lengkap per kendaraan).
- **User & Role:** Dua peran: pemilik (akses penuh, termasuk manajemen pengguna, laporan keuangan) dan kasir (akses operasional: pendaftaran, transaksi, akses laporan dasar).

### Kebutuhan Lanjutan / Fitur Tambahan (Fase Berikutnya)
- **Manajemen Piutang/Retur:** Sistem utang piutang jika pelanggan bayar tertunda, pencatatan retur barang/jasa. *(Belum MVP karena kompleks.)*
- **Reorder Otomatis:** Peringatan stok minimum & generate permintaan beli ke supplier.
- **Laporan Laba Rugi / Kas:** Perhitungan laba berdasarkan harga beli/jual (kas masuk dan keluar). Arus kas (cashflow) harian/bulanan. *(Untuk MVP cukup ringkasan pendapatan.)*
- **Integrasi Pembayaran Digital:** QRIS atau payment gateway, integrasi e-mail/SMS notifikasi (jika nanti perlu online); tidak dibangun awal karena kompleks.
- **Manajemen Akun Mekanik:** Login mekanik, booking online, CRM, payroll, BI, dan fitur lanjutan tidak masuk scope awal.

**Masalah riil sering ditemui:** Pencatatan manual (buku) menyebabkan data hilang/kesalahan, stok tidak terkontrol (selisih stok), sulit melacak barang terlaris atau sisa stok, nota/dokumen servis yang seragam membingungkan admin, dan ketiadaan riwayat kendaraan/estimasi terdokumentasi. Aplikasi ini harus mengatasi masalah tersebut secara minimal.

---

## 2. Alur Kerja (Workflow End-to-End)

1. **Database Lookup / Pendaftaran:** Pelanggan datang (walk-in). Kasir cari data pelanggan berdasarkan nama atau nomor plat kendaraan. Jika belum terdaftar, input Data Pelanggan dan Data Kendaraan baru (hubungkan ke pelanggan).
2. **Inspeksi Awal & Estimasi:** Kasir/owner mencatat keluhan/layanan yang diperlukan. Buat Work Order (WO) berupa estimasi: pilih jenis jasa (biaya tenaga kerja) dan spare part yang perkiraan diperlukan (dengan qty). Catat mekanik yang ditugasi (hanya nama). Status WO masih `Draft/Estimasi`.
3. **Otorisasi Layanan:** Pemilik (atau kasir mewakili pemilik) meninjau estimasi. Jika setuju, atur status WO ke `Approved/In Progress`. *(Asumsi: Owner/manager menyetujui secara offline lalu kasir ubah status di sistem.)*
4. **Pengerjaan Servis:** Mekanik melaksanakan pekerjaan. Bagian inventory: setiap kali mekanik mengambil spare part, kasir melakukan pengeluaran stok (`stock-out`) pada sistem (mengurangi stok). Jasa mekanik dicatat (misalnya menit/jam yang dipakai) jika diperlukan perhitungan berbeda. Catat tanggal mulai dan target selesai. Status WO: `In Progress`.
5. **Pengeluaran Spare Part & Tambahan Pekerjaan:** Jika terjadi tambahan pekerjaan atau penggantian suku cadang lain saat pengerjaan, perbarui WO (tambahkan item dan harga). Jika perlu spare part yang tidak ada, kasir/owner lakukan pembelian ke supplier (pembaruan stok masuk) sebelum dipakai. Setiap mutasi stok (`in`/`out`) dicatat (lihat titik mutasi stok di bawah).
6. **Penyelesaian Servis:** Setelah semua pekerjaan selesai, ubah status WO menjadi `Completed`. Total biaya dihitung (jumlah jasa + harga part).
7. **Invoice/Nota:** Sistem meng-generate nota final gabungan (`parts + jasa`) berdasarkan detail WO. Invoice memicu pencatatan transaksi: kurangi stok part (jika belum dikurangi) dan jadikan pendapatan tertagih. Cetak/serahkan nota ke pelanggan. *(Titik mutasi stok: stok dikurangi saat penggunaan part, dan transaksi baru dicatat saat invoice dibuat; titik mutasi kas terjadi saat pembayaran.)*
8. **Pembayaran:** Pelanggan membayar (tunai atau non-tunai). Kasir merekam pembayaran terkait invoice. Jika pembayaran penuh, status invoice jadi `Paid`. Jika pembayaran sebagian diperbolehkan *(asumsi minim)*, rekam sisanya sebagai `Outstanding`. Setiap pembayaran masuk mengubah kas/arus kas.
9. **Penutupan & Update Riwayat:** Setelah lunas, WO/archive selesai; catat riwayat servis di data kendaraan untuk referensi. Data historis WO dan invoice disimpan.

### Titik Mutasi Penting
- **Stok Sparepart:** Berubah saat ada `stock-out` (sparepart dikeluarkan untuk WO atau penjualan langsung) dan `stock-in` (pembelian suku cadang). Harus direkam di inventory ledger (atomic).
- **Transaksi Keuangan:** Saat invoice dibuat, simpan entri piutang/pendapatan (meski bisa di-post saat bayar). Saat pembayaran, simpan entri kas masuk dan kurangi utang pelanggan. Transaksi invoice+payment harus atomic untuk konsistensi.
- **Audit:** Semua perubahan (pembuatan WO, perubahan status, mutasi stok, pembayaran) dicatat dalam log aktivitas untuk audit (pakai activity log). Ini menjaga idempotency: misalnya, mencegah stok berkurang dobel jika invoice diduplikasi.

### State Machine (Status WO/Invoice)
- **WO:** `Draft` → `Approved` → `In Progress` → `Completed` → `Invoiced/Closed`.
- **Invoice:** `Unpaid` → `Paid` (bisa inklusif partial jika skema kredit).

Untuk penjualan sparepart saja (tanpa servis), prosedurnya mirip: buat WO/Invoice hanya dengan item part (tanpa jasa) dan lakukan pembayaran. Disarankan memakai satu sistem invoice terintegrasi untuk semua penjualan (`parts + service`), agar sederhana dan laporan konsisten (menjadi perbedaan jenis baris dalam satu nota, bukan modul terpisah).

---

## 3. Modul & Output

Rancang modul inti minimal dan entitas utamanya sebagai berikut:

- **Master Pelanggan (Customer):**
  - **UI:** Halaman daftar pelanggan, fitur pencarian, detail, tambah/edit pelanggan (nama, alamat, telepon, email).
  - **Tabel:** `customers` (`id`, `nama`, `kontak`, `email`, `alamat`, `…`, `timestamps`, `deleted_at`).
  - **Relasi:** One-to-many ke `vehicles`.
  - **Soft Delete:** Ya (`$useSoftDeletes = true` pada `CustomerModel`, agar riwayat layanan tidak hilang). - **Master Kendaraan (Vehicle):** - **UI:** Daftar kendaraan (kolom: no. plat, model, tahun, pelanggan). Bisa ditambah dari halaman pelanggan. - **Tabel:** `vehicles` (`id`, `customer_id` FK, `plat_nomor` unique, `tipe`, `merk`, `tahun`, `…`, `deleted_at`). - **Relasi:** `belongsTo` `customers`, `hasMany` `work_orders`. - **Unique:** `plat_nomor`. - **Soft Delete:** Ya (`$useSoftDeletes = true` pada `VehicleModel`, untuk menjaga history).
- **Master Mekanik:** *(Opsional untuk log kerja)*
  - **UI:** Daftar mekanik (nama, keahlian). Sistem tidak memerlukan login mekanik, hanya penyebutan nama di WO.
  - **Tabel:** `mechanics` (`id`, `nama`, `spesialisasi`, `…`).
- **Master Sparepart (Items):**
  - **UI:** List stok (kode, nama, harga beli, harga jual, stok sisa, supplier). Form tambah/edit sparepart.
  - **Tabel:** `parts` (`id`, `kode` unique, `nama`, `unit_harga_beli`, `unit_harga_jual`, `stock`, `unit`, `supplier_id` FK, `…`, `deleted_at`).
  - **Relasi:** `belongsTo` `suppliers` (opsional), `hasMany` `purchase_items`, `work_order_parts`.
  - **Soft Delete:** Ya (`$useSoftDeletes = true` pada `PartModel`). - **Master Jasa (Service Catalog):** - **UI:** Daftar jenis jasa/labor (kode/judul, deskripsi, tarif per unit). - **Tabel:** `services` (`id`, `kode` unique, `nama`, `deskripsi`, `harga`, `deleted_at`). - **Relasi:** `hasMany` `work_order_services`. - **Soft Delete:** Ya (`$useSoftDeletes = true` pada `ServiceModel`).
- **Master Supplier:**
  - **UI:** Daftar supplier, tambah/edit (nama, kontak, alamat).
  - **Tabel:** `suppliers` (`id`, `nama`, `kontak`, `alamat`, `…`).
  - **Relasi:** `hasMany` `purchases` atau `parts`.
- **Pembelian (Purchases):** *(Opsional tahap awal; dianggap tambahan jika inventory perlu masuk.)*
  - **UI:** List pembelian (no. PO, tanggal, supplier, total). Form buat PO/pembelian: tambah baris item sparepart + qty.
  - **Tabel:** `purchases` (`id`, `supplier_id`, `tanggal`, `total`, `…`), dan `purchase_items` (`purchase_id` FK, `part_id` FK, `qty`, `harga_beli`).
  - **Output:** Cetak PO/nota pembelian (PDF). Update stok: saat menerima barang, stok sparepart bertambah (`stock-in`, mutasi tercatat).
  - **Relevansi:** Jika langsung beli offline, untuk MVP bisa tambahkan stok manual tanpa modul pembelian.
- **Inventory / Stok Barang:**
  - **UI:** Tabel mutasi stok (`in`/`out`) per sparepart, fitur stock opname (adjustment). Laporan stok (daftar barang, stock sisa, stock minimum).
  - **Tabel:** `inventory_transactions` (`id`, `part_id`, `type_enum` `[IN/OUT/ADJ]`, `qty`, `tanggal`, `ref_id`/`ref_type`, `keterangan`).
  - **Constraint:** Stok tidak boleh negatif (cek di aplikasi/database).
- **Work Order / Service:**
  - **UI:** Daftar work order (WO), dengan filter/status. Form WO baru: pilih pelanggan, kendaraan, tambah item servis (dari katalog) dan sparepart (dari stok) dengan qty. Tetapkan mekanik.
  - **Tabel:** `work_orders` (`id`, `customer_id`, `vehicle_id`, `tanggal_buat`, `status`, `total_estimasi`, `total_aktual`, `mekanik_id`, `keterangan`, `created_by`, `approved_by`, `completed_by`, `timestamps`).
  - **Tabel Detail:**
    - `work_order_services` (`id`, `work_order_id`, `service_id`, `qty`, `price`) – rincian jasa yang diberikan.
    - `work_order_parts` (`id`, `work_order_id`, `part_id`, `qty`, `unit_price`) – bagian suku cadang dipakai.
  - **Relasi:** `work_orders` `belongsTo` customer/vehicle/mechanic; `hasMany` ke detail jasa/parts.
  - **Output:** Cetak work order slip/estimasi (opsional: untuk diserahkan ke mekanik).
- **Penjualan / Invoice / POS:**
  - **UI:** Daftar invoice / penjualan, filter periode/status (`due`/`paid`). Saat WO selesai, buat invoice otomatis (atau manual): list gabungan jasa + sparepart (ambil dari WO). Bisa juga bikin invoice tanpa WO (untuk penjualan sparepart-only): form pilih sparepart dan qty, customer, kendaraan (opsional).
  - **Tabel:** `invoices` (`id`, `work_order_id` nullable, `invoice_no`, `tanggal`, `customer_id`, `vehicle_id`, `subtotal`, `pajak` (jika ada), `diskon`, `total`, `status` `[Unpaid/Paid]`, `paid_amount`, `created_by`, `timestamps`).
  - **Tabel Items:** `invoice_items` (`id`, `invoice_id`, `item_type` enum`[service/part]`, `item_id`, `qty`, `unit_price`, `total_price`).
  - **Output Cetak:** Invoice/Struk penjualan (PDF/print), yang mencantumkan detail, pajak, total, logo bengkel, dsb.
- **Pembayaran (Payments):**
  - **UI:** Tabel pembayaran, dan form “bayar tagihan”: pilih invoice, masukkan jumlah, metode (tunai/transfer), tanggal. Jika bayar sebagian, sisanya tercatat sebagai piutang (utang pelanggan).
  - **Tabel:** `payments` (`id`, `invoice_id`, `tanggal`, `jumlah`, `metode`, `keterangan`, `created_by`).
  - **Efek:** Update `invoice.paid_amount` dan jika lunas, `invoice.status` jadi `Paid`. Update kas/arus kas pada laporan.
- **Laporan & Dashboard:**
  - **UI:** Halaman ringkasan (dashboard) untuk pemilik: penjualan hari ini, saldo kas, stok menipis. Menu Laporan: Laporan Penjualan harian/bulanan (termasuk jasa vs part), Laporan Stok (barang tersisa, permintaan order), Laporan Riwayat Kendaraan (servis per kendaraan), dan Laporan Keuangan sederhana (pendapatan vs biaya pembelian).
  - **Output:** Tampilkan di layar; sediakan opsi export PDF/Excel untuk laporan penting (misalnya laporan stok dan penjualan) dengan `dompdf/dompdf` dan `phpoffice/phpspreadsheet`.
- **User & Role:**
  - **UI:** *(Hanya untuk Pemilik)* halaman manajemen pengguna: Buat akun kasir, atur role (`owner`/`cashier`).
  - **Tabel:** Gunakan tabel bawaan **CodeIgniter Shield** (`users`, `auth_identities`, `auth_groups_users`, `auth_permissions_users`) untuk autentikasi, *groups/roles*, dan *permissions*, serta relasi `created_by`/`approved_by` ke `users.id`.
  - **Keamanan:** Semua route/auth menggunakan CodeIgniter Shield, *password hashing* bawaan CI4/Shield, dan HTTPS.

**Skema Domain Model Inti:** Entitas utama: `Customers` (pelanggan), `Vehicles` (kendaraan), `Parts` (sparepart), `Services` (jasa), `Suppliers`, `WorkOrders`, `Invoices`, `Payments`, `Users`/`Shield Groups & Permissions`, `InventoryTransactions`. Relasi misal: `vehicle` `belongsTo` `customer`; `WO` `belongsTo` `vehicle` & `customer`; `WO` `hasMany` `parts`/`services`; `invoice` `belongsTo` `WO`/`customer`; `payment` `belongsTo` `invoice`. Desain DB minimal cukup denormalisasi seperlunya (misal simpan harga barang/jasa di detail untuk snapshot). Gunakan foreign key dan index untuk kolom pencarian (`plate`, `invoice_no`). Gunakan soft delete (`deleted_at` + `$useSoftDeletes = true`) untuk tabel master (`pelanggan`, `kendaraan`, `sparepart`, `jasa`) agar histori tidak hilang. Hindari over-normalisasi (misal tabel kategori barang hanya jika perlu).  **Menu Contoh (MVP vs Lanjutan):** - **MVP:** Dashboard, Pelanggan, Kendaraan, Sparepart, Jasa, Work Order, Invoice/Penjualan, Pembayaran, Laporan Dasar, Pengguna (Only Owner). - **Fase Berikut:** Pembelian, Supplier, Stok opname/adjustment, Laporan Lanjutan (Keuangan, Laba Rugi), Notifikasi stok rendah.  ---  ## 4. Rekomendasi Package & Ekosistem CodeIgniter 4  - **Framework Inti:** **CodeIgniter 4** (`codeigniter4/framework`, seri `4.7.x`, gunakan constraint `^4.7`). Pastikan ekstensi PHP inti CI4 aktif (`intl`, `mbstring`, `json`, `curl`, serta ekstensi driver DB `mysqli`/`pdo_mysql` atau `pgsql`). - **Autentikasi & Role/Permission:** **`codeigniter4/shield`** untuk manajemen *login/session/token*, *groups/roles* (`owner`, `cashier`), dan *permissions* melalui *authorization filters* serta *helper* Shield (`auth()->user()`, `inGroup()`, `can()`). - **PDF / Invoice:** **`dompdf/dompdf`** (diinstal via Composer dan dipanggil lewat `Service`/`Helper` CI4) untuk merender *view* HTML nota/invoice dan PO ke PDF/cetak. Umumnya cukup untuk layout nota standar; pastikan ekstensi `ext-dom` dan `ext-mbstring` (serta `ext-gd` bila memakai gambar/logo) tersedia. - **Export / Import Excel & CSV:** **`phpoffice/phpspreadsheet`** untuk mengekspor laporan stok/penjualan ke `.xlsx`/`.csv` dan membaca file impor data awal (seperti stok awal sparepart). Pastikan ekstensi `ext-zip`, `ext-xml`/`ext-dom`, dan `ext-gd` aktif pada PHP. - **Upload / Media:** Gunakan validasi file bawaan CI4 (`$this->request->getFile(...)`) dan simpan berkas ke folder terkelola (`writable/uploads` atau storage terpisah) bila kelak ada foto kendaraan/bukti transfer. Untuk MVP, skip *media library* berat agar tetap sederhana.
- **Activity / Audit Log:** Evaluasi **`tatter/audits`** untuk pelacakan perubahan data *model* di CI4, namun untuk aksi domain kritis (`buat WO`, `ubah status`, `mutasi stok`, `pembayaran`) dan penjagaan *idempotency*, rekomendasikan **tabel `activity_logs` ringan** yang dipanggil langsung dari *Service layer* (dapat dikombinasikan dengan `tatter/audits` jika diinginkan, setelah memverifikasi kecocokan versi terhadap `codeigniter4/framework` `4.7.x` dan PHP yang dipakai).
- **Frontend:** Gunakan *View* PHP native CodeIgniter 4 + **Tailwind CSS** (opsional **Alpine.js** untuk form dinamis seperti tambah baris *sparepart* dan jasa). Hindari *admin panel* berat di awal jika kebutuhan CRUD sudah jelas.
- **Utilities & Testing:** **CodeIgniter Debug Toolbar** (aktif hanya pada `CI_ENVIRONMENT=development`), *built-in* `Logger` (`writable/logs`), serta **PHPUnit** (`vendor/bin/phpunit`) dan *Seeder* CI4 untuk menguji alur WO → invoice → pembayaran, transaksi DB, dan mutasi stok.

---

## 5. Anti Over-Engineering (Batasan Fitur)

Hindari implementasi berikut di awal:
- **Multi-cabang kompleks:** Tidak perlu sinkronisasi real-time antar cabang atau sistem cloud/offline. Fokus satu basis data lokal saja.
- **Akuntansi Lengkap:** Integrasi jurnal akuntansi/ledger ganda, otomatisasi hitung HPP, pajak PPN, dll. *(Cukup laporan pendapatan kas neto sederhana.)*
- **Fitur Karyawan Lanjutan:** Modul payroll, shift mekanik, atau CRM/loyalti pelanggan tidak perlu awal (khusus fitur internal backend).
- **Integrasi Pihak Ketiga:** WhatsApp API, payment gateway online, e-commerce, booking online dinonaktifkan awal, kecuali khusus diminta.
- **Aplikasi Mobile:** Hanya web responsive; pembuatan native/hybrid mobile ditunda.
- **Teknologi Berat:** Microservices, event bus, multi-tenant, serverless, integrasi hardware (barcode scanner, POS hardware) tidak perlu; gunakan monolithic modular biasa.

### Arsitektur yang Disarankan
Modular monolit **CodeIgniter 4**, dengan hubungan relasional (`MySQL`/`MariaDB` atau `PostgreSQL`). Gunakan **Service Layer** (`App\Services`) untuk logika penting (misal proses *checkout invoice* dan mutasi stok agar mudah di-*test*). Jaga semua operasi stok/pembayaran dalam **transaksi DB CodeIgniter 4** (`$db->transException(true)->transStart()` ... `transComplete()` atau `transBegin()`/`transCommit()`/`transRollback()`). Anjurkan **idempotency**: misalnya, cegah pembuatan *invoice* ganda untuk WO yang sama atau pengurangan stok berulang pada satu referensi transaksi. *Queue* hanya jika ada proses berat di fase lanjut. Observability sederhana: gunakan *Logger* CI4, **CodeIgniter Debug Toolbar** di *development*, dan *monitoring* backup DB.  ---  ## 6. Rencana Implementasi  ### Fase/Sprint (Contoh 4 Sprint × 2 Minggu) 1. **Sprint 1:** *Setup* **CodeIgniter 4** (`^4.7`), pasang & konfigurasi **CodeIgniter Shield** untuk *role* `owner` dan `cashier`. Bangun modul Master: Pelanggan, Kendaraan, Sparepart, Jasa, Supplier. *Migration* & *Model* (dengan `$useSoftDeletes = true` pada master relevan) selesai, CRUD via *View* CI4.
   - *Sprint Deliverable:* Fungsi master data, user login, role/permission.
   - *Acceptance:* Kasir dapat login, menambah pelanggan/kendaraan/sparepart, data tersimpan (cek DB).
2. **Sprint 2:** Implementasi Inventory & Pembelian dasar. Tabel `inventory_transactions`. Modul pembelian (entry stok masuk) & mutasi stok (`stock-in`/`stock-out`/`adjustment`) di *Service* dengan transaksi DB dan pencegahan stok negatif.
   - *Deliverable:* Halaman stok barang + mutasi, pembelian ke supplier.
   - *Acceptance:* Kasir bisa input penerimaan barang, stok bertambah tercatat. Laporan stok menampilkan jumlah aktual.
3. **Sprint 3:** Work Order & POS/Invoice. Buat modul WO (estimasi servis). Detail input jasa+parts, tetapkan mekanik. Setelah WO selesai, buat generate invoice. Tabel `invoices` dan `invoice_items`. Cetak nota via **`dompdf/dompdf`**.
   - *Acceptance:* Kasir membuat WO, memprosesnya ke invoice, invoice tercetak (PDF). Stok sparepart berkurang sesuai WO.
4. **Sprint 4:** Pembayaran & Laporan. Tambahkan modul pembayaran (hubung ke invoice, status `paid`). Laporan dasar (penjualan harian, stok, riwayat kendaraan) dengan ekspor **`phpoffice/phpspreadsheet`**. Implementasikan *audit log* ringan (`activity_logs` / evaluasi `tatter/audits`).
   - *Acceptance:* Kasir merekam pembayaran, invoice lunas. Laporan harian menampilkan total pendapatan & stok kritis. Audit log mencatat aksi kunci.

### UAT / Acceptance Criteria
- **Keamanan:** Otentikasi/autoritas CodeIgniter Shield bekerja (kasir hanya bisa akses fitur yang diizinkan).
- **Proses Transaksi:** Alur WO → invoice → pembayaran tanpa error, stok terupdate, data konsisten meski reload halaman.
- **Data Konsistensi:** Tidak ada data hilang saat pembuatan invoice/pembayaran (transaksi DB sukses dan atomik).
- **Respon UI:** Tampilan validasi jelas (misal, tidak dapat membuat invoice tanpa barang/jasa atau melebihi stok tersedia).
- **Rollback/Restore:** Backup DB (dump) otomatis setiap hari; uji restore data (restore point recovery).

### Risiko & Mitigasi
- **Data Manual dan Pelatihan:** Pengguna baru butuh adaptasi. Sediakan manual singkat dan pelatihan input data awal.
- **Tidak Ada Data Migrasi:** Risiko minimal; bila data lama ada, sediakan fitur import CSV/Excel via `phpoffice/phpspreadsheet`.
- **Integritas Stok:** Lakukan stok opname berkala; fitur stock adjustment untuk koreksi manual perbedaan fisik.
- **Keamanan:** Gunakan HTTPS, batasi login ke IP lokal/korporat jika perlu. Rutin update patch `codeigniter4/framework` dan `codeigniter4/shield`. Jangan pakai paket tidak terverifikasi.

### Backup & Restore
Gunakan solusi backup DB (`mysqldump` atau `pg_dump` via cron) setiap malam. Pertimbangkan backup berkas `writable/` secara berkala bila ada lampiran/arsip PDF. Uji rutin restore di lingkungan staging.

---

## Referensi
- **CodeIgniter 4** (`codeigniter4/framework`, seri `4.7.x`) – dokumentasi resmi, *soft deletes* pada `Model`, dan *database transactions*.
- **CodeIgniter Shield** (`codeigniter4/shield`) – autentikasi, *groups/roles*, *permissions*, dan tabel bawaan Shield.
- **Dompdf** (`dompdf/dompdf`) – generasi PDF nota/invoice dan PO.
- **PhpSpreadsheet** (`phpoffice/phpspreadsheet`) – ekspor/impor Excel & CSV.
- **Tatter Audits** (`tatter/audits`) & *custom `activity_logs`* – evaluasi kompatibilitas CI4 4.7.x dan *audit trail* transaksi.
- **PHPUnit** & **CodeIgniter Debug Toolbar** – pengujian dan *debugging*.
- Studi kasus/manajemen bengkel (masalah pencatatan manual) & desain ERD bengkel (entitas pelanggan, kendaraan, mekanik, sparepart, work order, invoice, pembayaran).

```
