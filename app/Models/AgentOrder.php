<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentOrder extends Model
{
    use HasFactory;

    protected $table = 'agentorders';
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class,'agent_id','id');
    }
    public function orderdetails()
    {
        return $this->hasMany(Orderdetails::class,'order_id','id');
    }
    public function distribute()
    {
        return $this->belongsTo(User::class,'assign_id','id');
    }
}
