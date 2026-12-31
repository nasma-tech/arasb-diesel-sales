<?php

namespace App\Models\PaymentsModel;

use App\Models\PaymentMethodsModel\PaymentMethodsModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentsModel extends Model
{
    protected $table = 'Payments';
    protected $primaryKey = 'id';
    public $timestamps = false;

    use SoftDeletes;

    protected $fillable = [
        'sale_contract_id',
        'payment_amount',
        'payment_date',
        'payment_method_id',
        'payment_tracking_code',
        'payment_description',
        'payment_document',
        'user_id',
    ];

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethodsModel::class, 'payment_method_id', 'id');
    }
}