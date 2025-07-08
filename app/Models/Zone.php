<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zone extends Model
{
    use HasFactory;

    // protected $fillable = ['name', 'status'];

    public function carrier_range_prices()
    {
        return $this->hasMany(CarrierRangePrice::class);
    }
    public function upozila()
    {
        return $this->belongsTo(City::class, 'upozilla_id');
    }
    protected $fillable = ['id', 'name', 'upozilla_id', 'status', 'created_at', 'updated_at'];
    public $timestamps = true;
    public $incrementing = false;
}
