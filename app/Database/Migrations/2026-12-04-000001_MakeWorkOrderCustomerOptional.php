<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Walk-in / cek cepat: WO dan invoice boleh tanpa pelanggan/kendaraan terdaftar.
 *
 * Catatan: di SQLite, mengubah kolom lewat Forge akan melakukan rebuild tabel
 * dan dapat merusak foreign key milik tabel anak. Karena itu rebuild dilakukan
 * manual dengan PRAGMA foreign_keys = OFF.
 */
class MakeWorkOrderCustomerOptional extends Migration
{
    public function up(): void
    {
        if ($this->db->DBDriver === 'SQLite3') {
            $this->rebuildWorkOrdersSqlite();
            $this->rebuildInvoicesSqlite();

            return;
        }

        $this->forge->modifyColumn('work_orders', [
            'customer_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'vehicle_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
        ]);

        $this->forge->modifyColumn('invoices', [
            'customer_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
        ]);
    }

    public function down(): void
    {
        // Sengaja no-op: mengembalikan NOT NULL berisiko gagal jika sudah ada data walk-in.
    }

    private function rebuildWorkOrdersSqlite(): void
    {
        $this->db->query('PRAGMA foreign_keys = OFF');
        $this->db->query('DROP TABLE IF EXISTS work_orders_new');
        $this->db->query(<<<'SQL'
            CREATE TABLE work_orders_new (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                wo_number VARCHAR(30) NULL,
                customer_id INTEGER NULL,
                vehicle_id INTEGER NULL,
                status VARCHAR(20) DEFAULT 'draft',
                notes TEXT NULL,
                work_date DATE NULL,
                completed_at DATETIME NULL,
                invoiced_at DATETIME NULL,
                cancelled_at DATETIME NULL,
                created_by INTEGER NULL,
                updated_by INTEGER NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                CONSTRAINT work_orders_wo_number_unique UNIQUE (wo_number),
                CONSTRAINT work_orders_customer_id_foreign FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE ON UPDATE RESTRICT,
                CONSTRAINT work_orders_vehicle_id_foreign FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE ON UPDATE RESTRICT
            )
            SQL);
        $this->db->query('INSERT INTO work_orders_new (id, wo_number, customer_id, vehicle_id, status, notes, work_date, completed_at, invoiced_at, cancelled_at, created_by, updated_by, created_at, updated_at)
            SELECT id, wo_number, customer_id, vehicle_id, status, notes, work_date, completed_at, invoiced_at, cancelled_at, created_by, updated_by, created_at, updated_at FROM work_orders');
        $this->db->query('DROP TABLE work_orders');
        $this->db->query('ALTER TABLE work_orders_new RENAME TO work_orders');
        $this->db->query('CREATE INDEX IF NOT EXISTS work_orders_customer_id_index ON work_orders(customer_id)');
        $this->db->query('CREATE INDEX IF NOT EXISTS work_orders_vehicle_id_index ON work_orders(vehicle_id)');
        $this->db->query('CREATE INDEX IF NOT EXISTS work_orders_status_index ON work_orders(status)');
        $this->db->query('CREATE INDEX IF NOT EXISTS work_orders_work_date_index ON work_orders(work_date)');
        $this->db->query('PRAGMA foreign_keys = ON');
    }

    private function rebuildInvoicesSqlite(): void
    {
        $this->db->query('PRAGMA foreign_keys = OFF');
        $this->db->query('DROP TABLE IF EXISTS invoices_new');
        $this->db->query(<<<'SQL'
            CREATE TABLE invoices_new (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                invoice_number VARCHAR(30) NULL,
                work_order_id INTEGER NULL,
                customer_id INTEGER NULL,
                vehicle_id INTEGER NULL,
                invoice_date DATE NULL,
                subtotal DECIMAL(15,2) DEFAULT 0,
                total DECIMAL(15,2) DEFAULT 0,
                paid_amount DECIMAL(15,2) DEFAULT 0,
                status VARCHAR(20) DEFAULT 'unpaid',
                notes TEXT NULL,
                request_token VARCHAR(64) NULL,
                created_by INTEGER NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                CONSTRAINT invoices_invoice_number_unique UNIQUE (invoice_number),
                CONSTRAINT invoices_work_order_id_unique UNIQUE (work_order_id),
                CONSTRAINT invoices_request_token_unique UNIQUE (request_token),
                CONSTRAINT invoices_work_order_id_foreign FOREIGN KEY (work_order_id) REFERENCES work_orders(id) ON DELETE SET NULL ON UPDATE RESTRICT,
                CONSTRAINT invoices_customer_id_foreign FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE ON UPDATE RESTRICT,
                CONSTRAINT invoices_vehicle_id_foreign FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE SET NULL ON UPDATE RESTRICT
            )
            SQL);
        $this->db->query('INSERT INTO invoices_new (id, invoice_number, work_order_id, customer_id, vehicle_id, invoice_date, subtotal, total, paid_amount, status, notes, request_token, created_by, created_at, updated_at)
            SELECT id, invoice_number, work_order_id, customer_id, vehicle_id, invoice_date, subtotal, total, paid_amount, status, notes, request_token, created_by, created_at, updated_at FROM invoices');
        $this->db->query('DROP TABLE invoices');
        $this->db->query('ALTER TABLE invoices_new RENAME TO invoices');
        $this->db->query('CREATE INDEX IF NOT EXISTS invoices_customer_id_index ON invoices(customer_id)');
        $this->db->query('CREATE INDEX IF NOT EXISTS invoices_vehicle_id_index ON invoices(vehicle_id)');
        $this->db->query('CREATE INDEX IF NOT EXISTS invoices_status_index ON invoices(status)');
        $this->db->query('CREATE INDEX IF NOT EXISTS invoices_invoice_date_index ON invoices(invoice_date)');
        $this->db->query('PRAGMA foreign_keys = ON');
    }
}
