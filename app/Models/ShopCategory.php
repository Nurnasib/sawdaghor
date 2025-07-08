<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App;

class ShopCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name','branch_id', 'order_level','image','status'];

    public function shops() {
        return $this->hasMany(Shop::class,'shop_category_id','id');
    }

}
