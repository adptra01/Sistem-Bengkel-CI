<?php
namespace App\Models;
use CodeIgniter\Model;

class InvoiceModel extends Model
{
    protected $table = 'invoices';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $useTimestamps = true;
    protected $allowedFields = ['invoice_number','work_order_id','customer_id','vehicle_id','customer_name','vehicle_plate','invoice_date','subtotal','total','paid_amount','status','notes','request_token','created_by'];
}
