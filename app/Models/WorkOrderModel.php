<?php
namespace App\Models;
use CodeIgniter\Model;

class WorkOrderModel extends Model
{
    protected $table = 'work_orders';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $useTimestamps = true;
    protected $allowedFields = ['wo_number','customer_id','vehicle_id','customer_name','vehicle_plate','status','notes','work_date','completed_at','invoiced_at','cancelled_at','created_by','updated_by'];
}
