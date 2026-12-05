<?php

namespace App\Models\ParkingInventoryFilesModel;

use App\Models\ParkingInventoryModel\ParkingInventoryModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ParkingInventoryFilesModel extends Model
{
    protected $table = 'ParkingInventoryFiles';
    protected $primaryKey = 'id';
    public $timestamps = false;

    use SoftDeletes;

    protected $fillable = [
        "parking_inventory_id",
        "parking_title",
        "parking_file",
        "created_at",
        "updated_at",
        "deleted_at",
        'picture_title',
    ];

    public function parkingInventory()
    {
        return $this->belongsToMany(ParkingInventoryModel::class, 'parking_inventory_id', 'id');
    }
}