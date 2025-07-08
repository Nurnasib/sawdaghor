<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistributorOrder extends Model
{
    use HasFactory;

    public function orderdetails()
    {
        return $this->hasMany(DistributorOrderdetails::class,'order_id','id');
    }
    public function user()
    {
        return $this->belongsTo(User::class,'distributor_id','id');
    }
}
