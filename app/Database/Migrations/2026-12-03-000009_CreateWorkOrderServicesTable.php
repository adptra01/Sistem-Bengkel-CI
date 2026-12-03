<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateWorkOrderServicesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'work_order_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'service_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'service_name' => ['type'=>'VARCHAR','constraint'=>150],
            'qty' => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>1],
            'price' => ['type'=>'DECIMAL','constraint'=>'15,2','default'=>0],
            'subtotal' => ['type'=>'DECIMAL','constraint'=>'15,2','default'=>0],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('work_order_id');
        $this->forge->addKey('service_id');
        $this->forge->addForeignKey('work_order_id','work_orders','id','CASCADE','CASCADE');
        $this->forge->addForeignKey('service_id','services','id','SET NULL','RESTRICT');
        $this->forge->createTable('work_order_services', true);
    }
    public function down(): void { $this->forge->dropTable('work_order_services', true); }
}
