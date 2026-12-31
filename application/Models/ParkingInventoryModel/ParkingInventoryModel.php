<?php

namespace App\Models\ParkingInventoryModel;

use App\Models\ParkingInventoryFilesModel\ParkingInventoryFilesModel;
use App\Models\PlateInfoModel\PlateInfoModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class ParkingInventoryModel extends Model
{
    protected $table = 'ParkingInventory';
    protected $primaryKey = 'id';
    public $timestamps = false;
    
    use SoftDeletes;

    protected $fillable = [
        'chassis_number',
        'car_group_id',
        'car_brand_id',
        'car_model_id',
        'car_tip_id',
        'price_amount',
        'has_plate',
        'owner_type',
        'parking_id',
        'production_year',
        'car_mileage',
        'condition_id',
        'description',
        'exit_status',
        'user_id',
     ];

    public function plateInfo(): HasOne
    {
        return $this->hasOne(PlateInfoModel::class, 'parking_inventory_id', 'id');
    }
    public function parkingInventoryFile(): HasMany
    {
        return $this->hasMany(ParkingInventoryFilesModel::class, 'parking_inventory_id', 'id');
    }

}