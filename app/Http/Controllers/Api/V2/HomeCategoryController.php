<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Resources\V2\HomeCategoryCollection;
use App\Models\Category;
use Illuminate\Http\Request;
use Cache;

class HomeCategoryController extends Controller
{
    public function index(Request $request)
    {
        $page = $request->get('page');
        // $branch_id = auth()->user()->branch_id;
        $branch_id = $request->get('branch_id');
        if(!empty($branch_id)){
            if( Cache::has('app.category-'.$branch_id.'-'.$page) ){
                return Cache::get('app.category-'.$branch_id.'-'.$page);
            }else{
                return Cache::rememberForever('app.category-'.$branch_id.'-'.$page, function() use ($branch_id){
                    $category = Category::query();
                    if($branch_id){
                        $category = $category->where('branch_id',$branch_id);
                    }
                    $category = $category->orderBy('order_level','DESC')->get();

                    return new HomeCategoryCollection($category);
                });
            }
        }else{
            $page = $request->get('page');
            if( Cache::has('app.category-'.$page) ){
                return Cache::get('app.category-'.$page);
            }else{
                return Cache::rememberForever('app.category-'.$page, function(){
                    $category = Category::query();
                    if(auth()->user()){
                        $category = $category->where('branch_id',auth()->user()->branch_id);
                    }
                    $category = $category->orderBy('order_level','DESC')->get();

                    return new HomeCategoryCollection($category);
                });
            }

        }
        // dd(auth()->user());




    }
}
