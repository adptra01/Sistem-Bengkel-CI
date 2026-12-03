<?php
namespace App\Models;
use CodeIgniter\Model;

class InventoryTransactionModel extends Model
{
    protected $table = 'inventory_transactions';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $useTimestamps = false; // created_at only set manually
    protected $allowedFields = ['part_id','type','qty','stock_after','supplier_id','reference_type','reference_id','note','transaction_date','created_by','created_at'];
}
