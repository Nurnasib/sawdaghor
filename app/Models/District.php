<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    use HasFactory;

    // use SoftDeletes; 

    protected $fillable = [
        'id',
        'name',
        'country_id',
        'status',
        'created_at',
        'updated_at',
    ];


    public $timestamps = true;
    public $incrementing = false;
}
