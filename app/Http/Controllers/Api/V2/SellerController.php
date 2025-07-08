<?php
namespace App\Http\Controllers\Api\V2;

use App\Http\Resources\V2\CategoryNameCollection;
use App\Http\Resources\V2\ShopCategoryResource;
use App\Http\Resources\V2\ShopCollection;
use App\Http\Resources\V2\ShopUpResource;
use App\Models\Category;
use App\Models\Shop;
use App\Models\ShopCategory;
use Cache;

class SellerController extends Controller {

    function shopcategory(){
       $shop =  Shop::where('branch_id', auth()->user()->userBranch->id)->whereIn('user_id', verified_sellers_id())->orderBy('order_level','DESC');
       $shopcategory = ShopCategory::where('status', 1)->whereIn('id', $shop->pluck('shop_category_id'))->orderBy('order_level','DESC')->get();

       $array = [];

       $object1 = ShopCategoryResource::collection($shopcategory);
       $object2 = ShopUpResource::collection($shop->whereIn('shop_category_id',[0,""])->get());

       foreach($object1 as $value){
           array_push($array,$value);
       }

        foreach($object2 as $value){
            array_push($array,$value);
        }

        return $array;
    }

    public function categoryshop($id){
        $branch_id = get_branch_id();

        if( Cache::has('app.shop-'.$id.'category-'.$branch_id)){
            return Cache::get('app.shop-'.$id.'category-'.$branch_id);
        }else{
            return Cache::rememberForever('app.shop-'.$id.'category-'.$branch_id, function () use ($id,$branch_id) {
                $query = Shop::where('branch_id', $branch_id)->whereIn('user_id', verified_sellers_id())->where('shop_category_id',$id)->orderBy('order_level','DESC')->get();
                return new ShopCollection($query);
            });
        }
    }

    public function seller_product_category($id){
                $shop = Shop::find($id);
                $products = \App\Models\Product::where('user_id', $shop->user_id)->where('published', 1)->where('approved', 1)->pluck('category_id');
         
                $category = Category::whereIn('id',$products)->orderBy('order_level','DESC')->get();

                return new CategoryNameCollection($category);
    }
}
?>
