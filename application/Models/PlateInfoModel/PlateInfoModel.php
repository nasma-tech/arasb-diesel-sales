<?php

namespace App\Models\PlateInfoModel;

use App\Models\ParkingInventoryModel\ParkingInventoryModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlateInfoModel extends Model
{
    protected $table = 'PlateInfo';
    protected $primaryKey = 'id';
    public $timestamps = false;

    use SoftDeletes;

    protected $fillable = [
        'parking_inventory_id',
        'plate_first_number',
        'plate_letter',
        'plate_second_number',
        'plate_city',
        'user_id',
    ];

    public function parkingInventory()
    {
        return $this->belongsTo(ParkingInventoryModel::class, 'parking_inventory_id', 'id');
    }
}