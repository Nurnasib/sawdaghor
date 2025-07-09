<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\AffiliatePayment;
use App\Models\Payment;
use App\Models\BranchCollection;
use App\Models\Order;
use App\Models\SellerCategory;
use App\Utility\NotificationUtility;

use Artisan;
use Cache;
use Carbon\Carbon;
use CoreComponentRepository;

class AdminController extends Controller
{
    /**
     * Show the admin dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function admin_dashboard(Request $request)
    {
        CoreComponentRepository::initializeCache();

        // $root_categories = Category::where('level', 0)->get();
        // $cached_graph_data = Cache::remember('cached_graph_data', 86400, function() use ($root_categories){
        //     $num_of_sale_data = null;
        //     $qty_data = null;
        //     foreach ($root_categories as $key => $category){
        //         $category_ids = \App\Utility\CategoryUtility::children_ids($category->id);
        //         $category_ids[] = $category->id;
        //         if(auth()->user()->user_type == 'branch'){
        //             $products = Product::where('branch_id',auth()->user()->branch->id)->with('stocks')->whereIn('category_id', $category_ids)->get();
        //          }else{
        //             $products = Product::with('stocks')->whereIn('category_id', $category_ids)->get();
        //         }
        //         $qty = 0;
        //         $sale = 0;
        //         foreach ($products as $key => $product) {
        //             $sale += $product->num_of_sale;
        //             foreach ($product->stocks as $key => $stock) {
        //                 $qty += $stock->qty;
        //             }
        //         }
        //         $qty_data .= $qty.',';
        //         $num_of_sale_data .= $sale.',';
        //     }
        //     $item['num_of_sale_data'] = $num_of_sale_data;
        //     $item['qty_data'] = $qty_data;

        //     return $item;
        // });

        if(!empty($request->date_range)){
            $date_range = $request->date_range;
        }else{
            $startDate = Carbon::now(); //returns current day
            $endDate = Carbon::now(); //returns current day
            $firstDay = $startDate->firstOfMonth();
            $lastDay = $endDate->lastOfMonth();
            $date_range = date('Y-m-d', strtotime($firstDay)). ' / ' .date('Y-m-d', strtotime($lastDay)); //"2023-08-01 / 2023-08-31"
        }
        // dd($date_range);
        $du_to_admin = 0;
        $du_to_affiliate = 0;
        $delivery_boy_remaining = 0;
        $total_admin_paid = 0;
        $total_affiliate_paid = 0;
        $total_seller_paid = 0;
        $total_paid = 0;
        $delivery_boy_Collection = 0;

        if(auth()->user()->user_type == 'admin'){
            // DB::table('products')
            //   ->where('weight', '1.00')
            //   ->update(['weight' => '1']);
            //$products = Product::where('weight', 'LIKE', "%.00")->get();
            // foreach ($products as $key => $value) {

            //     $update = Product::find($value->id);
            //     $update->weight = str_replace('.00',"",$value->weight);
            //     $update->save();
            // }

            $total_sell = \App\Models\Order::where('payment_status','paid');
            $total_income = \App\Models\Order::where('payment_status','paid');
            $monthly_sell = \App\Models\Order::where('payment_status','paid');
            $monthly_income = \App\Models\Order::where('payment_status','paid');
            $seller_income = \App\Models\CommissionHistory::query();
            $du_to_admin = \App\Models\CommissionHistory::query();
            $du_to_affiliate = \App\Models\AffiliateLog::where('status',1);
            $total_shipping_cost = \App\Models\Order::query();
            $monthly_shipping_cost = \App\Models\Order::query();
            $delivery_boy_remaining = \App\Models\DeliveryHistory::query();
            $delivery_boy_collection = \App\Models\DeliveryBoyCollection::query();

            $total_admin_paid = BranchCollection::query();
            $total_affiliate_paid = AffiliatePayment::query();
            $total_seller_paid =  Payment::query();

            $order_count = \App\Models\Order::where('delivery_status','!=','pending')->count();
            $pending_order_count = \App\Models\Order::where('delivery_status','pending')->count();
            $customer_count =  \App\Models\User::where('user_type', 'customer')->where('email_verified_at', '!=', null)->count();
            $seller_count = \App\Models\User::where('user_type', 'seller')->where('email_verified_at', '!=', null)->count();
            $affiliate_count = \App\Models\User::where('user_type', 'affiliate')->count();
            $delivery_boy_count = \App\Models\User::where('user_type', 'delivery_boy')->count();

        }else{
            $total_sell = \App\Models\Order::where('branch_id',auth()->user()->branch->id)->where('payment_status','paid');
            $total_income = \App\Models\Order::where('branch_id',auth()->user()->branch->id)->where('payment_status','paid');
            $monthly_sell = \App\Models\Order::where('branch_id',auth()->user()->branch->id)->where('payment_status','paid');
            $monthly_income = \App\Models\Order::where('branch_id',auth()->user()->branch->id)->where('payment_status','paid');
            $seller_income = \App\Models\CommissionHistory::where('branch_id',auth()->user()->branch->id);
            $du_to_admin = \App\Models\CommissionHistory::where('branch_id',auth()->user()->branch->id);
            $du_to_affiliate = \App\Models\AffiliateLog::where('branch_id',auth()->user()->branch->id)->where('status',1);
            $total_shipping_cost = \App\Models\Order::where('branch_id',auth()->user()->branch->id)->where('payment_status','paid');
            $monthly_shipping_cost = \App\Models\Order::where('branch_id',auth()->user()->branch->id)->where('payment_status','paid');

            $delivery_boy_remaining = \App\Models\DeliveryHistory::where('branch_id',auth()->user()->branch->id);
            $delivery_boy_collection = \App\Models\DeliveryBoyCollection::where('branch_id',auth()->user()->branch->id);

            $total_admin_paid = BranchCollection::where('branch_id',auth()->user()->branch->id);
            $total_affiliate_paid = AffiliatePayment::where('branch_id',auth()->user()->branch->id);
            $total_seller_paid =  Payment::where('branch_id',auth()->user()->branch->id);

            $order_count = \App\Models\Order::where('branch_id',auth()->user()->branch->id)->where('delivery_status','!=','pending')->count();
            $pending_order_count = \App\Models\Order::where('branch_id',auth()->user()->branch->id)->where('delivery_status','pending')->count();
            $customer_count =  \App\Models\User::where('user_type', 'customer')->where('branch_id',auth()->user()->branch->id)->where('email_verified_at', '!=', null)->count();
            $seller_count = \App\Models\User::where('user_type', 'seller')->where('branch_id',auth()->user()->branch->id)->where('email_verified_at', '!=', null)->count();
            $affiliate_count = \App\Models\User::where('user_type', 'affiliate')->where('branch_id',auth()->user()->branch->id)->count();
            $delivery_boy_count = \App\Models\User::where('user_type', 'delivery_boy')->where('branch_id',auth()->user()->branch->id)->count();

        }
        if ($date_range) {
            $date_range1 = explode(" / ", $date_range);
            $monthly_sell = $monthly_sell->where('created_at', '>=', $date_range1[0])->where('created_at', '<=', $date_range1[1]);
            $monthly_income = $monthly_income->where('created_at', '>=', $date_range1[0])->where('created_at', '<=', $date_range1[1]);
            $monthly_shipping_cost = $monthly_shipping_cost->where('created_at', '>=', $date_range1[0])->where('created_at', '<=', $date_range1[1]);

            // $total_sell = $total_sell->where('created_at', '>=', $date_range1[0])->where('created_at', '<=', $date_range1[1]);
            // $total_income = $total_income->where('created_at', '>=', $date_range1[0])->where('created_at', '<=', $date_range1[1]);
            // $seller_income = $seller_income->where('created_at', '>=', $date_range1[0])->where('created_at', '<=', $date_range1[1]);

            // $total_admin_paid = $total_admin_paid->where('created_at', '>=', $date_range1[0])->where('created_at', '<=', $date_range1[1]);
            // $total_affiliate_paid = $total_affiliate_paid->where('created_at', '>=', $date_range1[0])->where('created_at', '<=', $date_range1[1]);
            // $total_seller_paid =  $total_seller_paid->where('created_at', '>=', $date_range1[0])->where('created_at', '<=', $date_range1[1]);

            // $du_to_admin = $du_to_admin->where('created_at', '>=', $date_range1[0])->where('created_at', '<=', $date_range1[1]);
            // $du_to_affiliate = $du_to_affiliate->where('created_at', '>=', $date_range1[0])->where('created_at', '<=', $date_range1[1]);
            // $delivery_boy_remaining = $delivery_boy_remaining->where('created_at', '>=', $date_range1[0])->where('created_at', '<=', $date_range1[1]);
            // $delivery_boy_collection = $delivery_boy_collection->where('created_at', '>=', $date_range1[0])->where('created_at', '<=', $date_range1[1]);
            // $total_shipping_cost = $total_shipping_cost->where('created_at', '>=', $date_range1[0])->where('created_at', '<=', $date_range1[1]);

        }
        $total_sell = $total_sell->sum('grand_total');
        $total_income = $total_income->sum('total_profit');
        $monthly_sell = $monthly_sell->sum('grand_total');
        $monthly_income = $monthly_income->sum('total_profit');
        $seller_income = $seller_income->sum('seller_earning');
        $du_to_admin = $du_to_admin->sum('admin_earning');
        $du_to_affiliate = $du_to_affiliate->sum('amount');
        $delivery_boy_remaining = $delivery_boy_remaining->sum('earning');
        $delivery_boy_collection = $delivery_boy_collection->sum('collection_amount');
        $monthly_shipping_cost = $monthly_shipping_cost->sum('shipping_cost');

        $total_admin_paid = $total_admin_paid->sum('amount');
        $total_affiliate_paid = $total_affiliate_paid->sum('amount');
        $total_seller_paid = $total_seller_paid->sum('amount');

        $total_shipping_cost = $total_shipping_cost->sum('shipping_cost');
        $total_paid = $total_admin_paid+$total_affiliate_paid+$total_seller_paid;

        $du_to_admin = $du_to_admin-$total_admin_paid;
        $du_to_affiliate = $du_to_affiliate-$total_affiliate_paid;

        $payble = $seller_income+$du_to_affiliate+$du_to_admin;

        $balance = ($total_income+$total_shipping_cost)-($payble+$total_paid);

        $delivery_boy_remaining = $delivery_boy_remaining-$delivery_boy_collection;

        // $order = Order::latest()->first();
        // NotificationUtility::sendDeliveryBoyFirebaseNotification($order);

        return view('backend.dashboard', compact('total_sell', 'total_income','seller_income','du_to_admin','du_to_affiliate','total_shipping_cost','delivery_boy_remaining','order_count','pending_order_count','customer_count','seller_count','affiliate_count','delivery_boy_count','balance','date_range','total_paid','payble','monthly_sell','monthly_income','monthly_shipping_cost'));
    }
    public function create()
    {

        return view('backend.agent.create');
    }
    function clearCache(Request $request)
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        flash(translate('Cache cleared successfully'))->success();
        return back();
    }


   //seller category methods inside admin
    public function sellerCatIndex()
    {
        $categories = SellerCategory::all();
        return view('backend.seller_category.index', compact('categories'));
    }

    public function sellerCatStore(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        SellerCategory::create(['name' => $request->name, 'status' => 0]);
        return response()->json(['success' => true]);
    }

    public function sellerCatEdit($id)
    {
        $category = SellerCategory::findOrFail($id);
        return response()->json($category);
    }

    public function sellerCatUpdate(Request $request, $id)
    {
        $request->validate(['name' => 'required|string|max:255']);
        SellerCategory::where('id', $id)->update(['name' => $request->name]);
        return response()->json(['success' => true]);
    }

    public function sellerCatDelete($id)
    {
        SellerCategory::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }


    //seller category status active/inactive
    public function toggleStatus(Request $request)
    {
        $category = SellerCategory::findOrFail($request->id);
        $category->status = $category->status == 1 ? 0 : 1;
        $category->save();

        return response()->json([
            'success' => true,
            'status' => $category->status
        ]);
    }



}
