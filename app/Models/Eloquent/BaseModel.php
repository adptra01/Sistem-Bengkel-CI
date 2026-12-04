<?php

namespace App\Models\Eloquent;

use App\Libraries\Eloquent;
use Illuminate\Database\Eloquent\Model;

abstract class BaseModel extends Model
{
    protected $guarded = [];

    public function __construct(array $attributes = [])
    {
        // Ensure the Illuminate Eloquent container is resolved before any query runs.
        Eloquent::boot();

        parent::__construct($attributes);
    }
}
