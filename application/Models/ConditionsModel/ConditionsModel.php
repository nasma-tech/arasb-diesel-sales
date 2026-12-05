<?php

namespace App\Models\ConditionsModel;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ConditionsModel extends Model
{
    protected $table = 'Conditions';
    protected $primaryKey = 'id';
    public $timestamps = false;
    
    use SoftDeletes;

    protected $fillable = [
        'condition_title',
        'user_id'
    ];

}