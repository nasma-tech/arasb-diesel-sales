<?php

namespace App\Models\AllocationsModel;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AllocationsModel extends Model
{
    protected $table = 'Allocations';
    protected $primaryKey = 'id';
    public $timestamps = false;
    
    use SoftDeletes;

    protected $fillable = [
        'sale_contract_id',
        'allocation_type',
        'allocation_reference_id',
        'allocation_status',
        'user_id',
    ];

}