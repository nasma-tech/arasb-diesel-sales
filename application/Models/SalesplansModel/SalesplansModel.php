<?php

namespace App\Models\SalesplansModel;

use App\Models\SalesPlansProductsModel\SalesPlansProductsModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalesplansModel extends Model
{
    protected $table = 'SalesPlans';
    protected $primaryKey = 'id';
    public $timestamps = false;
    
    use SoftDeletes;

    protected $fillable = [
        'car_group_id',
        'car_brand_id',
        'car_model_id',
        'car_tip_id',
        'supplier_company_id',
        'sales_plan_serial_number',
        'status',
        'user_id',
    ];

    public function products()
    {
        return $this->hasMany(SalesPlansProductsModel::class, 'sales_plan_id', 'id');
    }
}