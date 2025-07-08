<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PickupRegistration extends Model
{
    use HasFactory;

    public function pickupregistartion()
    {
        return $this->HasMany(PickupRegistrationDetails::class,'registration_id','id');
    }
}
