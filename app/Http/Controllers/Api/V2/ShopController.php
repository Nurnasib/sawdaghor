<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Resources\V2\ProductCollection;
use App\Http\Resources\V2\ProductMinibyCategoryCollection;
use App\Http\Resources\V2\ProductMiniCollection;
use App\Http\Resources\V2\ShopCollection;
use App\Http\Resources\V2\ShopDetailsCollection;
use App\Models\Product;
use App\Models\Shop;
use Illuminate\Http\Request;
use App\Utility\SearchUtility;
use App\Models\User;
use Cache;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $shop_query = Shop::query();

        if ($request->name != null && $request->name != "") {
            $shop_query->where("name", 'like', "%{$request->name}%");
            SearchUtility::store($request->name);
        }

        return new ShopCollection($shop_query->whereIn('user_id', verified_sellers_id())->paginate(10));

        //remove this , this is for testing
        //return new ShopCollection($shop_query->paginate(10));
    }

    public function info($id)
    {
        return new ShopDetailsCollection(Shop::whereHas('user')->where('id', $id)->first());
    }

    public function shopOfUser($id)
    {
        return new ShopCollection(Shop::where('user_id', $id)->get());
    }

    public function allProducts(Request $request,$id)
    {

        $page = $request->get('page');
        if( Cache::has('app.al-products-'.$id.'-'.$page) ){
            return Cache::get('app.al-products-'.$id.'-'.$page);
        }else{
            return Cache::rememberForever('app.al-products-'.$id.'-'.$page, function () use ($id) {
                $shop = Shop::findOrFail($id);
                return new ProductMiniCollection(Product::where('user_id', $shop->user_id)->where('published',1)->orderBy('num_of_sale','DESC')->paginate(15));
                // return new ProductMiniCollection(Product::select('id','name','description','thumbnail_img','unit_price','unit','weight','num_of_sale','discount_start_date','discount','discount_type')->where('user_id', $shop->user_id)->where('published',1)->orderBy('num_of_sale','DESC')->paginate(10));

            });
        }
    }

    public function topSellingProducts($id)
    {
        $shop = Shop::findOrFail($id);

        return Cache::remember("app.top_selling_products-$id", 86400, function () use ($shop){
            return new ProductMiniCollection(Product::where('user_id', $shop->user_id)->where('published',1)->orderBy('num_of_sale', 'desc')->limit(10)->get());
        });
    }

    public function featuredProducts($id)
    {
        $shop = Shop::findOrFail($id);

        return Cache::remember("app.featured_products-$id", 86400, function () use ($shop){
            return new ProductMiniCollection(Product::where(['user_id' => $shop->user_id, 'seller_featured' => 1])->where('published',1)->latest()->limit(10)->get());
        });
    }

    public function newProducts($id)
    {
        $shop = Shop::findOrFail($id);

        return Cache::remember("app.new_products-$id", 86400, function () use ($shop){
            return new ProductMiniCollection(Product::where('user_id', $shop->user_id)->where('published',1)->orderBy('created_at', 'desc')->limit(10)->get());
        });
    }

    public function brands($id)
    {

    }

    public function shopsByBranch(Request $request,$id){
        $page = $request->get('page');
        if( Cache::has('app.shop-'.$id.'-'.$page) ){
            return Cache::get('app.shop-'.$id.'-'.$page);
        }else{
            return Cache::rememberForever('app.shop-'.$id.'-'.$page, function () use ($id) {

                $query = Shop::where('branch_id',$id)->whereIn('user_id', verified_sellers_id())->orderBy('order_level','DESC')
            ->paginate(30);
                return new ShopCollection($query);
            });
        }
    }

    public function shopName($id)
    {
        $shop = Shop::find($id);
        return response()->json([
            'result' => true,
            'id' => $shop->id,
            'name' => $shop->name,
            'phone' => $shop->phone,
            'logo' => uploaded_asset($shop->logo),
            'products' => new ProductMinibyCategoryCollection(Product::where('user_id', $shop->user_id)->where('published',1)->orderBy('order_level','DESC')->paginate(15)),
        ]);
    }
}
