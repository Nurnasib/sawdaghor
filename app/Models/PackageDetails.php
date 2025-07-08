<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageDetails extends Model
{
    use HasFactory;

    public function user(){

        return $this->belongsTo(User::class,'customer_id');
    }
    public function package(){

        return $this->belongsTo(Package::class,'package_id','id');
    }
}
