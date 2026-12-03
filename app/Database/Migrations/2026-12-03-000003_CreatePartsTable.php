<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreatePartsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'name' => ['type'=>'VARCHAR','constraint'=>150],
            'sku' => ['type'=>'VARCHAR','constraint'=>50,'null'=>true],
            'description' => ['type'=>'TEXT','null'=>true],
            'sell_price' => ['type'=>'DECIMAL','constraint'=>'15,2','default'=>0],
            'stock_qty' => ['type'=>'INT','constraint'=>11,'default'=>0],
            'min_stock' => ['type'=>'INT','constraint'=>11,'default'=>0],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
            'deleted_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('name');
        $this->forge->addKey('sku');
        $this->forge->createTable('parts', true);
    }
    public function down(): void { $this->forge->dropTable('parts', true); }
}
