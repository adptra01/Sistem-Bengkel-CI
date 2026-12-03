<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateInventoryTransactionsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'part_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'type' => ['type'=>'VARCHAR','constraint'=>10], // IN, OUT, ADJ
            'qty' => ['type'=>'INT','constraint'=>11], // signed
            'stock_after' => ['type'=>'INT','constraint'=>11],
            'supplier_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'reference_type' => ['type'=>'VARCHAR','constraint'=>50,'null'=>true],
            'reference_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'note' => ['type'=>'TEXT','null'=>true],
            'transaction_date' => ['type'=>'DATETIME','null'=>true],
            'created_by' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'created_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('part_id');
        $this->forge->addKey('type');
        $this->forge->addKey('supplier_id');
        $this->forge->addKey(['reference_type','reference_id']);
        $this->forge->addKey('transaction_date');
        $this->forge->addForeignKey('part_id','parts','id','CASCADE','RESTRICT');
        $this->forge->addForeignKey('supplier_id','suppliers','id','SET NULL','RESTRICT');
        $this->forge->createTable('inventory_transactions', true);
    }
    public function down(): void { $this->forge->dropTable('inventory_transactions', true); }
}
