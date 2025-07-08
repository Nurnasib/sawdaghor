<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncomeCategory extends Model
{
    use HasFactory;

    public function category()
    {
        return $this->belongsTo(IncomeCategory::class, 'categorie_id', 'id');
    }
    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id', 'id');
    }
}
