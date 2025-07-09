<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    // use HasFactory;

    public function user()
    {
    return $this->belongsTo(User::class);
    }

    public function role()
    {
    return $this->belongsTo(Role::class);
    }

    public function pick_up_point()
    {
    	return $this->hasOne(PickupPoint::class);
    }

    public function zone()
    {
    return $this->belongsTo(Zone::class,'zone_id');
    }

    // Branch belongs to city/upazila
    public function city()
    {
        return $this->belongsTo(City::class, 'city_id', 'id');
    }

    public function upazila()
    {
        return $this->belongsTo(City::class, 'upozilla_id');
    }

    
}
