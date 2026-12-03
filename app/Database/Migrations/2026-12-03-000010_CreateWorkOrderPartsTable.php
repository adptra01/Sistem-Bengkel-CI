<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateWorkOrderPartsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'work_order_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'part_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'part_name' => ['type'=>'VARCHAR','constraint'=>150],
            'qty' => ['type'=>'INT','constraint'=>11,'default'=>1],
            'qty_issued' => ['type'=>'INT','constraint'=>11,'default'=>0],
            'price' => ['type'=>'DECIMAL','constraint'=>'15,2','default'=>0],
            'subtotal' => ['type'=>'DECIMAL','constraint'=>'15,2','default'=>0],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('work_order_id');
        $this->forge->addKey('part_id');
        $this->forge->addForeignKey('work_order_id','work_orders','id','CASCADE','CASCADE');
        $this->forge->addForeignKey('part_id','parts','id','SET NULL','RESTRICT');
        $this->forge->createTable('work_order_parts', true);
    }
    public function down(): void { $this->forge->dropTable('work_order_parts', true); }
}
