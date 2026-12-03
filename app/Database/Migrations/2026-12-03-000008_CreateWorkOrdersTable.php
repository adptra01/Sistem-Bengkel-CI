<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateWorkOrdersTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'wo_number' => ['type'=>'VARCHAR','constraint'=>30,'null'=>true],
            'customer_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'vehicle_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'status' => ['type'=>'VARCHAR','constraint'=>20,'default'=>'draft'],
            'notes' => ['type'=>'TEXT','null'=>true],
            'work_date' => ['type'=>'DATE','null'=>true],
            'completed_at' => ['type'=>'DATETIME','null'=>true],
            'invoiced_at' => ['type'=>'DATETIME','null'=>true],
            'cancelled_at' => ['type'=>'DATETIME','null'=>true],
            'created_by' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'updated_by' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('wo_number');
        $this->forge->addKey('customer_id');
        $this->forge->addKey('vehicle_id');
        $this->forge->addKey('status');
        $this->forge->addKey('work_date');
        $this->forge->addForeignKey('customer_id','customers','id','CASCADE','RESTRICT');
        $this->forge->addForeignKey('vehicle_id','vehicles','id','CASCADE','RESTRICT');
        $this->forge->createTable('work_orders', true);
    }
    public function down(): void { $this->forge->dropTable('work_orders', true); }
}
