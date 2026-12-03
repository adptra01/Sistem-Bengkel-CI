<?php
namespace App\Models;
use CodeIgniter\Model;

class WorkOrderPartModel extends Model
{
    protected $table = 'work_order_parts';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $useTimestamps = true;
    protected $allowedFields = ['work_order_id','part_id','part_name','qty','qty_issued','price','subtotal'];
}
