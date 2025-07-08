<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orderdetails extends Model
{
    use HasFactory;

    public function product()
    {
        return $this->belongsTo(Product::class,"products_id","id");
    }
    public function distributorprder()
    {
        return $this->belongsTo(AgentOrder::class,'order_id','id');
    }
}
