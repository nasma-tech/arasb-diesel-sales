<?php

namespace App\Models\PaymentMethodsModel;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentMethodsModel extends Model
{
    protected $table = 'PaymentMethods';
    protected $primaryKey = 'id';
    public $timestamps = false;
    
    use SoftDeletes;

    protected $fillable = [
        'method_title',
        'user_id',
    ];

}