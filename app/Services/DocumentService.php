<?php
namespace App\Services;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

class DocumentService
{
    /**
     * Generate next document number in format TYPE-YYYYMMDD-#### inside an existing transaction.
     */
    public function nextNumber(string $docType, BaseConnection $db, ?string $date = null): string
    {
        $date = $date ?: date('Y-m-d');
        $ymd = date('Ymd', strtotime($date));
        $builder = $db->table('document_sequences');
        // lock row if supported
        $row = $builder->where('doc_type', $docType)->where('seq_date', $date)->get()->getRow();
        if (! $row) {
            $db->table('document_sequences')->insert([
                'doc_type' => $docType,
                'seq_date' => $date,
                'last_number' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $num = 1;
        } else {
            $num = ((int) $row->last_number) + 1;
            $db->table('document_sequences')->where('id', $row->id)->update([
                'last_number' => $num,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
        return sprintf('%s-%s-%04d', strtoupper($docType), $ymd, $num);
    }
}
