<?php

namespace App\Models\SalesPlansProductsModel;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalesPlansProductsModel extends Model
{
    protected $table = 'SalesPlansProducts';
    protected $primaryKey = 'id';
    public $timestamps = false;

    use SoftDeletes;

    protected $fillable = [
        'sales_plan_id',
        'car_group_id',
        'car_brand_id',
        'car_model_id',
        'car_tip_id'
    ];

}