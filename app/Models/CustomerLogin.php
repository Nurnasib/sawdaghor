<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;

class CustomerLogin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'customer_logins';

    protected $fillable = ['name', 'phone', 'otp', 'otp_expires_at'];

    protected $hidden = ['otp'];

    public function loginUser()
    {
        return $this->hasOne(User::class);
    }

    public function getUserTypeAttribute()
    {
        return 'customer';
    }

}
