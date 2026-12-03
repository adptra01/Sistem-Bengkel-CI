<?php
namespace App\Models;
use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected $table = 'services';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $allowedFields = ['name','description','price'];
    protected $useTimestamps = true;
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[150]',
        'price' => 'permit_empty|decimal|greater_than_equal_to[0]',
    ];
}
