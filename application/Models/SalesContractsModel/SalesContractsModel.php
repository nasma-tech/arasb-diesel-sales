<?php

namespace App\Models\SalesContractsModel;

use App\Models\ContactProjectsModel\ContactProjectsModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalesContractsModel extends Model
{
    protected $table = 'SalesContracts';
    protected $primaryKey = 'id';
    public $timestamps = false;
    
    use SoftDeletes;

    protected $fillable = [
        'contact_projects',
        'contract_status',
        'user_id'
    ];

    public function project()
    {
        return $this->hasOne(ContactProjectsModel::class, 'id', 'contact_projects');
    }
}