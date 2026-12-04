<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Simpan nama pelanggan / plat kendaraan bebas (walk-in) tanpa harus
 * membuat data master terlebih dahulu.
 */
class AddWalkInSnapshots extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('work_orders', [
            'customer_name' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'vehicle_plate' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
        ]);

        $this->forge->addColumn('invoices', [
            'customer_name' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'vehicle_plate' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
        ]);
    }

    public function down(): void
    {
        // Sengaja no-op: tabel akan di-drop oleh migrasi pembuat tabel saat regress penuh.
    }
}
