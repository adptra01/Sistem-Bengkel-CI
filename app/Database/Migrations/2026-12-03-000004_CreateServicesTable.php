<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateServicesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'name' => ['type'=>'VARCHAR','constraint'=>150],
            'description' => ['type'=>'TEXT','null'=>true],
            'price' => ['type'=>'DECIMAL','constraint'=>'15,2','default'=>0],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
            'deleted_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('name');
        $this->forge->createTable('services', true);
    }
    public function down(): void { $this->forge->dropTable('services', true); }
}
