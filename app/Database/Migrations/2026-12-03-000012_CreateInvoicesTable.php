<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateInvoicesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'invoice_number' => ['type'=>'VARCHAR','constraint'=>30,'null'=>true],
            'work_order_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'customer_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'vehicle_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'invoice_date' => ['type'=>'DATE','null'=>true],
            'subtotal' => ['type'=>'DECIMAL','constraint'=>'15,2','default'=>0],
            'total' => ['type'=>'DECIMAL','constraint'=>'15,2','default'=>0],
            'paid_amount' => ['type'=>'DECIMAL','constraint'=>'15,2','default'=>0],
            'status' => ['type'=>'VARCHAR','constraint'=>20,'default'=>'unpaid'],
            'notes' => ['type'=>'TEXT','null'=>true],
            'request_token' => ['type'=>'VARCHAR','constraint'=>64,'null'=>true],
            'created_by' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('invoice_number');
        $this->forge->addUniqueKey('work_order_id');
        $this->forge->addUniqueKey('request_token');
        $this->forge->addKey('customer_id');
        $this->forge->addKey('vehicle_id');
        $this->forge->addKey('status');
        $this->forge->addKey('invoice_date');
        $this->forge->addForeignKey('work_order_id','work_orders','id','SET NULL','RESTRICT');
        $this->forge->addForeignKey('customer_id','customers','id','CASCADE','RESTRICT');
        $this->forge->addForeignKey('vehicle_id','vehicles','id','SET NULL','RESTRICT');
        $this->forge->createTable('invoices', true);
    }
    public function down(): void { $this->forge->dropTable('invoices', true); }
}
