<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zila extends Model
{
    use HasFactory;

    function district(){
       return $this->belongsTo(District::class,"districts_id","id");
    }
}
