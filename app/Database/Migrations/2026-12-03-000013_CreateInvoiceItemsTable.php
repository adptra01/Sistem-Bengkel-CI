<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateInvoiceItemsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'invoice_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'item_type' => ['type'=>'VARCHAR','constraint'=>20], // service|part
            'item_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'name' => ['type'=>'VARCHAR','constraint'=>150],
            'qty' => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>1],
            'price' => ['type'=>'DECIMAL','constraint'=>'15,2','default'=>0],
            'subtotal' => ['type'=>'DECIMAL','constraint'=>'15,2','default'=>0],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('invoice_id');
        $this->forge->addKey(['item_type','item_id']);
        $this->forge->addForeignKey('invoice_id','invoices','id','CASCADE','CASCADE');
        $this->forge->createTable('invoice_items', true);
    }
    public function down(): void { $this->forge->dropTable('invoice_items', true); }
}
