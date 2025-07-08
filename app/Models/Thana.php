<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Thana extends Model
{
    use HasFactory;

     function zila(){
        return $this->belongsTo(Zila::class,"zila_id","id");
     }
}
