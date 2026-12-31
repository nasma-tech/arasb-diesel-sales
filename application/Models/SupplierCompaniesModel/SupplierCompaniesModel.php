<?php

namespace App\Models\SupplierCompaniesModel;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupplierCompaniesModel extends Model
{
    protected $table = 'SupplierCompanies';
    protected $primaryKey = 'id';
    public $timestamps = false;

    use SoftDeletes;

    protected $fillable = [
        "company_name",
        "company_logo",
        "user_id",
    ];
}