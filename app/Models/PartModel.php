<?php
namespace App\Models;
use CodeIgniter\Model;

class PartModel extends Model
{
    protected $table = 'parts';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $allowedFields = ['name','sku','description','sell_price','stock_qty','min_stock'];
    protected $useTimestamps = true;
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[150]',
        'sku' => 'permit_empty|max_length[50]',
        'sell_price' => 'permit_empty|decimal|greater_than_equal_to[0]',
        'stock_qty' => 'permit_empty|integer',
        'min_stock' => 'permit_empty|integer|greater_than_equal_to[0]',
    ];
}
