<?php

namespace App\Models\ParkingsModel;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ParkingsModel extends Model
{
    protected $table = 'Parkings';
    protected $primaryKey = 'id';
    public $timestamps = false;
    
    use SoftDeletes;

    protected $fillable = [
        'parking_title',
        'parking_address',
        'user_id',
    ];

}