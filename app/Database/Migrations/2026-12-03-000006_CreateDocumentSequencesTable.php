<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateDocumentSequencesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'doc_type' => ['type'=>'VARCHAR','constraint'=>20],
            'seq_date' => ['type'=>'DATE'],
            'last_number' => ['type'=>'INT','constraint'=>11,'default'=>0],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['doc_type','seq_date']);
        $this->forge->createTable('document_sequences', true);
    }
    public function down(): void { $this->forge->dropTable('document_sequences', true); }
}
