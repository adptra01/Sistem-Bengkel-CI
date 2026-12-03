<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateVehiclesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'customer_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'plate_number' => ['type'=>'VARCHAR','constraint'=>30],
            'brand' => ['type'=>'VARCHAR','constraint'=>100,'null'=>true],
            'model' => ['type'=>'VARCHAR','constraint'=>100,'null'=>true],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
            'deleted_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('customer_id');
        $this->forge->addKey('plate_number');
        $this->forge->addForeignKey('customer_id','customers','id','CASCADE','RESTRICT');
        $this->forge->createTable('vehicles', true);
    }
    public function down(): void { $this->forge->dropTable('vehicles', true); }
}
