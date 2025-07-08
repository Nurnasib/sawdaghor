<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\V2\BranchCollection;
use App\Models\Branch;

class BranchController extends Controller
{
    public function index($stateId,Request $request)
    {
        $query = Branch::whereHas('user', function($query) use ($stateId,$request){ 
                    $query->where('city_id', $stateId);
                    if ($request->name != "" || $request->name != null) {
                        $query->where('branch_name', 'like', '%' . $request->name . '%');
                    }
                })->get();
        return  new BranchCollection($query);
    }
}
