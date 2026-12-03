<?php
namespace App\Models;
use CodeIgniter\Model;

class DocumentSequenceModel extends Model
{
    protected $table = 'document_sequences';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $useTimestamps = true;
    protected $allowedFields = ['doc_type','seq_date','last_number'];
}
