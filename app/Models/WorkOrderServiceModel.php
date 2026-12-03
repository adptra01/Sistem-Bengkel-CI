<?php
namespace App\Models;
use CodeIgniter\Model;

class WorkOrderServiceModel extends Model
{
    protected $table = 'work_order_services';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $useTimestamps = true;
    protected $allowedFields = ['work_order_id','service_id','service_name','qty','price','subtotal'];
}
