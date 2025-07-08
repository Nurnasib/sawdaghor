<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transection extends Model
{
    use HasFactory;
    use SoftDeletes;

    public function account()
    {
        return $this->belongsTo(Accounts::class, 'account_id', 'id');
    }

    protected $guarded = ["id"];
}
