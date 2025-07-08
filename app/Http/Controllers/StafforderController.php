<?php

namespace App\Http\Controllers;

use App\Models\AgentOrder;
use App\Models\Category;
use App\Models\DistributorOrder;
use App\Models\DistributorOrderdetails;
use App\Models\Orderdetails;
use App\Models\Product;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StafforderController extends Controller
{

    public function products(Request $request)
    {
        $categories = Category::all();
        $categoryId = $request->input('category_id');

        $productsQuery = Product::query();

        if ($categoryId) {
            $productsQuery->where('category_id', $categoryId);
        }

        $products = $productsQuery->paginate(12);
        return view('backend.stafforder.products', compact('products', 'categories'));
    }
    public function products2(Request $request)
    {
        $categories = Category::all();
        $categoryId = $request->input('category_id');

        $productsQuery = Product::query();

        if ($categoryId) {
            $productsQuery->where('category_id', $categoryId);
        }

        $products = $productsQuery->paginate(12);
        return view('backend.stafforder.products2', compact('products', 'categories'));
    }


    public function list1()
    {
        if (auth()->user()->user_type == 'agent') {
            $orders = AgentOrder::where('agent_id', auth()->user()->id)->get();
        } elseif (auth()->user()->user_type == 'admin') {
            $orders = AgentOrder::all();
        } elseif (auth()->user()->user_type == 'staff') {
            $myOrders = AgentOrder::where('staff_id', auth()->user()->id)->get();

            $othersOrders = AgentOrder::whereNotIn('status', ['pending', 'reject'])->get();
        }

        return view('backend.stafforder.index', compact('myOrders', 'othersOrders'));
    }


    public function list2()
    {
        if (auth()->user()->user_type == 'agent') {
            $orders = DistributorOrder::where('agent_id', auth()->user()->id)->get();
        } elseif (auth()->user()->user_type == 'admin') {
            $orders = DistributorOrder::all();
        } elseif (auth()->user()->user_type == 'staff') {
            $myOrders  = DistributorOrder::where('staff_id', auth()->user()->id)->get();
            $othersOrders = DistributorOrder::whereNotIn('status', ['pending', 'reject'])->get();
        }

        return view('backend.stafforder.index2', compact('myOrders', 'othersOrders'));
    }

    public function show($id)
    {
        $order = AgentOrder::findOrFail($id);

        $categories = Category::all();

        $productsQuery = Product::query();
        $products = $productsQuery->paginate(12);

        return view('backend.agent.show', compact('order', 'categories', 'products'));
    }

    public function reject(Request $request, $id)
    {
        $order = AgentOrder::findOrFail($id);
        $order->status = 'reject';
        $order->save();
        return response()->json($order);
    }

    public function processshow()
    {
        $order = AgentOrder::with('orderdetails')->where('status', 'processing')->where('agent_id', auth()->user()->id)->get();

        return view('backend.agent.processing_list', compact('order'));
    }

    public function edit($id, Request $request)
    {
        $order = AgentOrder::findOrFail($id);
        $categories = Category::all();
        $categoryId = $request->input('category_id');

        $productsQuery = Product::query();

        if ($categoryId) {
            $productsQuery->where('category_id', $categoryId);
        }

        $products = $productsQuery->paginate(12);


        return view('backend.agent.edit', compact('order', 'categories', 'products'));
    }

    public function update(Request $request, $id)
    {
        $order = AgentOrder::findOrFail($id);
        $order->status = 'processing';
        $order->save();

        $orderDetails = OrderDetails::where('order_id', $order->id)->get();

        if ($request->has('price') && is_array($request->price)) {
            foreach ($request->price as $key => $price) {
                $orders = $orderDetails->get($key);
                if ($orders) {
                    $orders->price = $price;
                    $orders->save();
                }
            }
        }

        flash(translate('Order Updated successfully'))->success();
        return back();
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            "product_unit.*" => 'nullable',
            "product_color.*" => 'nullable',
            "product_quantity.*" => 'required',
        ]);

        $orderNumber = "ORDER" . rand(10000, 99999);
        $orderDate = Carbon::now()->format('Y-m-d');
        $agentId = auth()->user()->id;

        $order = new AgentOrder();
        $order->order_number = $orderNumber;
        $order->order_note = $request->note;
        $order->order_date = $orderDate;
        $order->staff_Id = auth()->user()->id;
        $order->agent_id = $request->agent_id;

        if ($request->hasFile('attachments') && is_array($request->file('attachments'))) {
            $uploadedFiles = $request->file('attachments');
            $filePaths = [];

            foreach ($uploadedFiles as $file) {
                if ($file->isValid()) {
                    $fileName = 'attachment_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $filePath = '/uploads/attachments/' . $fileName;
                    $file->move(public_path('/uploads/attachments/'), $fileName);
                    $filePaths[] = $filePath;
                }
            }

            $order->attachments = json_encode($filePaths);
        }

        $order->save();

        if ($request->has('product_name') && is_array($request->product_name)) {
            foreach ($request->product_name as $key => $item) {
                $orderDetails = new OrderDetails();
                $product = Product::where("name",$item)->first();
                $orderDetails->product_name = $item ?? null;
                $orderDetails->order_id = $order->id;
                $orderDetails->products_id = $product->id ?? 0;
                $orderDetails->product_category = $request->product_category[$key] ?? null;
                $orderDetails->product_size = $request->product_size[$key] ?? null;
                $orderDetails->product_color = $request->product_color[$key] ?? null;
                $orderDetails->product_unit = $request->product_unit[$key] ?? null;
                if ($request->hasFile('product_thumbnail') && $request->file('product_thumbnail')[$key]->isValid()) {
                    $thumbnail = $request->file('product_thumbnail')[$key];
                    $thumbnailName = 'thumbnail_' . time() . '.' . $thumbnail->getClientOriginalExtension();
                    $thumbnail->move(public_path('uploads/orders'), $thumbnailName);
                    $orderDetails->product_thumbnail = $thumbnailName;
                } else {
                    $orderDetails->product_thumbnail = $request->product_thumbnail[$key] ?? null;
                }
                $orderDetails->product_quantity = $request->product_quantity[$key] ?? null;
                $orderDetails->price = $request->price[$key] ?? null;

                $orderDetails->save();
            }
        }

        flash(translate('Order Placed successfully'))->success();

        return redirect()->back();
    }


    public function store2(Request $request)
    {
        $validated = $request->validate([
            "product_unit.*" => 'nullable',
            "product_color.*" => 'nullable',
            "product_quantity.*" => 'required',
        ]);

        $orderNumber = "ORDER" . rand(10000, 99999);
        $orderDate = Carbon::now()->format('Y-m-d'); // Fixed the format
        $agentId = auth()->user()->id;

        $order = new DistributorOrder();
        $order->order_number = $orderNumber;
        $order->order_note = $request->note;
        $order->order_date = $orderDate;
        $order->staff_Id = auth()->user()->id;
        $order->distributor_id = $request->distributor_id;
        if ($request->hasFile('attachments') && is_array($request->file('attachments'))) {
            $uploadedFiles = $request->file('attachments');
            $filePaths = [];

            foreach ($uploadedFiles as $file) {
                if ($file->isValid()) {
                    $fileName = 'attachment_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $filePath = '/uploads/attachments/' . $fileName;
                    $file->move(public_path('/uploads/attachments/'), $fileName);
                    $filePaths[] = $filePath;
                }
            }

            $order->attachments = json_encode($filePaths);
        }

        $order->save();


        if ($request->has('product_name') && is_array($request->product_name)) {
            foreach ($request->product_name as $key => $item) {
                $orderDetails = new DistributorOrderdetails();
                $orderDetails->products_id =$request->product_id[$key] ?? null;
                $orderDetails->product_name = $item ?? null;
                $orderDetails->order_id = $order->id;
                $orderDetails->product_category = $request->product_category[$key] ?? null;
                $orderDetails->product_size = $request->product_size[$key] ?? null;
                $orderDetails->product_color = $request->product_color[$key] ?? null;
                $orderDetails->product_unit = $request->product_unit[$key] ?? null;
                if ($request->hasFile('product_thumbnail') && $request->file('product_thumbnail')[$key]->isValid()) {
                    $thumbnail = $request->file('thumbnail')[$key];
                    $thumbnailName = 'thumbnail_' . time() . '.' . $thumbnail->getClientOriginalExtension();
                    $thumbnail->move(public_path('uploads/orders'), $thumbnailName);
                    // $orderDetails->thumbnail = public_path('uploads/orders/') . $thumbnailName;
                    $orderDetails->product_thumbnail = $thumbnailName;
                } else {
                    $orderDetails->product_thumbnail = $request->product_thumbnail[$key];
                }
                $orderDetails->product_thumbnail = $request->product_thumbnail[$key] ?? null;
                $orderDetails->product_quantity = $request->product_quantity[$key] ?? null;
                $orderDetails->price = $request->price[$key] ?? null;


                $orderDetails->save();
            }
        }
        flash(translate('Order Created successfully'))->success();


        return redirect()->back();
    }

    public function upload(Request $request)
    {
        $request->validate([
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');
            $thumbnailName = 'thumbnail_' . time() . '.' . $thumbnail->getClientOriginalExtension();
            $thumbnail->move(public_path('uploads/goods'), $thumbnailName);
            return response()->json(['thumbnail_url' => static_asset('/uploads/goods/' . $thumbnailName)], 200);
        }
        return response()->json(['error' => 'No thumbnail provided'], 400);
    }
}
