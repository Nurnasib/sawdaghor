<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    use HasFactory;

    public function category()
    {
        return $this->belongsTo(IncomeCategory::class, 'incomecategorie_id', 'id');
    }
    public function subcategory()
    {
        return $this->belongsTo(IncomeCategory::class, 'incomesubcategorie_id', 'id');
    }

    public function chartOfaccount()
    {
        return $this->belongsTo(Accounts::class, 'chartofaccount_id', 'id');
    }
}
