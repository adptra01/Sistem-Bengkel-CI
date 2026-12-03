<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreatePaymentsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'invoice_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'amount' => ['type'=>'DECIMAL','constraint'=>'15,2'],
            'method' => ['type'=>'VARCHAR','constraint'=>30,'default'=>'cash'],
            'payment_date' => ['type'=>'DATETIME','null'=>true],
            'note' => ['type'=>'TEXT','null'=>true],
            'request_token' => ['type'=>'VARCHAR','constraint'=>64,'null'=>true],
            'created_by' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'created_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('invoice_id');
        $this->forge->addUniqueKey('request_token');
        $this->forge->addKey('payment_date');
        $this->forge->addForeignKey('invoice_id','invoices','id','CASCADE','RESTRICT');
        $this->forge->createTable('payments', true);
    }
    public function down(): void { $this->forge->dropTable('payments', true); }
}
