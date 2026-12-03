<?php
namespace App\Models;
use CodeIgniter\Model;

class VehicleModel extends Model
{
    protected $table = 'vehicles';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $allowedFields = ['customer_id','plate_number','brand','model'];
    protected $useTimestamps = true;
    protected $validationRules = [
        'customer_id' => 'required|is_natural_no_zero',
        'plate_number' => 'required|min_length[2]|max_length[30]',
        'brand' => 'permit_empty|max_length[100]',
        'model' => 'permit_empty|max_length[100]',
    ];
}
