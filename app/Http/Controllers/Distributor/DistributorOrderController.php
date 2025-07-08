<?php

namespace App\Http\Controllers\Distributor;

use App\Http\Controllers\Controller;
use App\Models\AgentOrder;
use App\Models\Category;
use App\Models\CommissionPayment;
use App\Models\DistributorOrder;
use App\Models\DistributorOrderdetails;
use App\Models\Orderdetails;
use App\Models\Product;
use App\Models\SalesCommission;
use App\Models\Staff;
use App\Models\User;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Str;
use Validator;

class DistributorOrderController extends Controller
{
    public function list2()
    {
        // Check if the user is authenticated as an employee
        if (auth('employee')->check()) {
            $orders = DistributorOrder::where('distributor_id', auth('employee')->user()->distributor_id)->get();
        }
        // Check if the user is authenticated as a normal user (Distributor or admin)
        elseif (auth()->check() && auth()->user()->user_type == 'Distributor') {
            $orders = DistributorOrder::where('distributor_id', auth()->user()->id)->get();
        } elseif (auth()->check() && auth()->user()->user_type == 'admin') {
            // If the user is an admin, get all distributor orders
            $distributors = User::where('user_type', 'Distributor')->pluck('id');
            $orders = DistributorOrder::whereIn('distributor_id', $distributors)->get();
        }

        return view('backend.Distributor.index2', compact('orders'));
    }

    public function list4()
    {
        if (auth('employee')->check()) {
            $orders = DistributorOrder::where('distributor_id', auth('employee')->user()->distributor_id)->get();
        } elseif (auth()->check() && auth()->user()->user_type == 'Super_Distributor') {
            $orders = DistributorOrder::where('distributor_id', auth()->user()->id)->get();
        } elseif (auth()->check() && auth()->user()->user_type == 'admin') {
            $distributors = User::where('distributor_type', 'Super_Distributor')->pluck('id');
            $orders = DistributorOrder::whereIn('distributor_id', $distributors)->get();
        }

        return view('backend.Distributor.Super-Distributor', compact('orders'));
    }

    public function filter(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $startDate = \Carbon\Carbon::parse($startDate);
        $endDate = \Carbon\Carbon::parse($endDate)->endOfDay();

        $payments = CommissionPayment::whereBetween('created_at', [$startDate, $endDate])->get();

        return view('backend.Distributor.daterange', compact('payments'));
    }


    public function paidhistory()
    {

        $payments = CommissionPayment::where('user_id', auth()->id())->get();
        return view('backend.Distributor.paidhistory', compact('payments'));
    }
    public function staffpaidhistory()
    {
        $payments = CommissionPayment::where('user_id', auth()->id())->get();
        return view('backend.Distributor.paidhistory', compact('payments'));
    }

    public function list3()
    {
        if (auth('employee')->check()) {
            // For employee, fetch orders assigned to the distributor they are associated with
            $orders = AgentOrder::where('assign_id', auth('employee')->user()->distributor_id)
                ->get();
        } else {
            $userId = auth()->user()->id;

            $agentIds = User::where('distributor_id', $userId)
                ->pluck('id');

            $orders = AgentOrder::where('assign_id', $userId)
                ->orWhereIn('agent_id', $agentIds)
                ->get();
        }

        return view('backend.Distributor.agent_index', compact('orders'));
    }



    public function updateStatus(Request $request, $id)
    {
        $order = DistributorOrder::findOrFail($id);
        $order->status = $request->input('status');
        $order->approved_by = auth()->user()->user_type;
        $order->save();

        return redirect()->back()->with('success', 'Order status updated successfully');
    }


    public function show($id)
    {
        // Fetch the order by ID
        $order = DistributorOrder::findOrFail($id);

        $categories = Category::all();

        $productsQuery = Product::query();
        $products = $productsQuery->paginate(12);

        return view('backend.Distributor.show', compact('order', 'categories', 'products'));
    }

    public function reject(Request $request, $id)
    {

        $order = DistributorOrder::findOrFail($id);
        $order->status = 'Reject';
        $order->save();
        return response()->json($order);
    }
    public function processshow()
    {
        if (auth()->check()) {
            $order = DistributorOrder::with('orderdetails')->where('status', 'processing')->where('distributor_id', auth()->user()->id)->get();

            return view('backend.Distributor.processing_list', compact('order'));
        } elseif (auth('employee')->check()) {
            $id = auth('employee')->user()->distributor_id;
            $order = DistributorOrder::with('orderdetails')->where('status', 'processing')->where('distributor_id', $id)->get();

            return view('backend.Distributor.processing_list', compact('order'));
        }
    }

    public function edit($id, Request $request)
    {
        $order = DistributorOrder::findOrFail($id);
        $categories = Category::all();
        $categoryId = $request->input('category_id');
        $productsQuery = Product::query();
        if ($categoryId) {
            $productsQuery->where('category_id', $categoryId);
        }
        $products = $productsQuery->get();
        return view('backend.Distributor.edit', compact('order', 'categories', 'products'));
    }

    public function update(Request $request, $id)
    {
        $order = DistributorOrder::findOrFail($id);
        $order->status = 'processing';
        $order->save();

        $currentOrderDetails = DistributorOrderdetails::where('order_id', $order->id)->get();
        $oldOrderIds = $request->removed_items ?? [];
        $old_order = $request->old_order ?? [];
        $existing = [];
        foreach ($currentOrderDetails as  $orderDetail) {

            if (!in_array($orderDetail->id, $oldOrderIds) && !in_array($orderDetail->id, $old_order)) {
                $orderDetail->delete();
            }else{
                $existing[]= $orderDetail->id;
            }
        }
        // dd($request->has('price'));
        // // Step 4: Add any new items from the `product_id` array
        if ($request->has('price_per_unit')) {
            foreach ($request->price_per_unit as $key => $newProductId) {
                if (!in_array(isset($request->disid[$key]) ? $request->disid[$key] : 0, $existing)) {
                    $orderDetail = new DistributorOrderdetails();
                    $orderDetail->order_id = $order->id;
                    $orderDetail->product_name = $request->product_name[$key] ?? null;
                    $orderDetail->product_unit = $request->productunit[$key] ?? null;
                    $orderDetail->product_quantity = $request->product_quantity[$key] ?? 0;
                    $orderDetail->price = $newProductId ?? null;
                    $orderDetail->save();
                }else{
                    $orderDetail = DistributorOrderdetails::find($request->disid[$key]);
                    $orderDetail->product_name = $request->product_name[$key] ?? null;
                    $orderDetail->product_unit = $request->productunit[$key] ?? null;
                    $orderDetail->product_quantity = $request->product_quantity[$key] ?? null;
                    $orderDetail->price = $newProductId ?? null;
                    $orderDetail->save();
                }
            }
        }

        flash(translate('Order updated successfully'))->success();
        return back();
    }




    public function addMessage(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $order = DistributorOrder::findOrFail($id);
        $staff = User::find($order->staff_id);
        $commission = 0;
        if ($staff) {
            if ($order->orderdetails) {
                foreach ($order->orderdetails as $orderdetails) {
                    if ($orderdetails->product) {
                        $product = $orderdetails->product;
                        $salesPercentage = (int) $product->sales_commission;
                        // Calculate the commission for the salesperson
                        $commission +=  $salesPercentage;
                    }
                }
            }
        }

        if ($request->message == "Received") {
            if ($commission > 0) {
                $checkcommision = SalesCommission::where("type", "distributor")->where("table_id", $id)->first();
                if (!$checkcommision) {
                    $salesCommission = new SalesCommission();
                    $salesCommission->type = "distributor";
                    $salesCommission->table_id = $id;
                    $salesCommission->user_id = $order->staff_id;
                    $salesCommission->amount = $commission;
                    $salesCommission->save();
                }
            }
        }

        $order->agent_message = $request->message;
        $order->save();

        return redirect()->back()->with('success', 'Message added successfully.');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            "product_unit.*" => 'required',
            "product_color.*" => 'required',
            "product_quantity.*" => 'required',
        ]);
        // dd($request->all());
        $orderNumber = "ORDER" . rand(10000, 99999);
        $orderDate = Carbon::now()->format('Y-m-d'); // Fixed the format
        // $agentId = auth()->user()->id;

        $order = new DistributorOrder();
        $order->order_number = $orderNumber;
        $order->order_note = $request->note;
        $order->order_date = $orderDate;
        if (auth('employee')->check()) {
            $order->distributor_id = auth('employee')->user()->distributor_id;
        } elseif (auth()->user()) {
            $order->distributor_id = auth()->user()->id;
        }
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
                $orderDetails->product_name = $item ?? null;
                $orderDetails->product_name = $item ?? null;
                $orderDetails->order_id = $order->id;
                $orderDetails->products_id = $request->product_id[$key] ?? null;
                $orderDetails->product_category = $request->product_category[$key] ?? null;
                $orderDetails->product_size = $request->product_size[$key] ?? null;
                $orderDetails->product_color = $request->product_color[$key] ?? null;
                $orderDetails->product_unit = $request->product_unit[$key] ?? null;
                if ($request->hasFile('product_thumbnail') && $request->file('product_thumbnail')[$key]->isValid()) {
                    $thumbnail = $request->file('thumbnail')[$key];
                    $thumbnailName = 'thumbnail_' . time() . '.' . $thumbnail->getClientOriginalExtension();
                    $thumbnail->move(public_path('uploads/orders'), $thumbnailName);
                    $orderDetails->product_thumbnail = $thumbnailName;
                } else {
                    $orderDetails->product_thumbnail = $request->product_thumbnail[$key];
                }
                if ($request->product_id[$key] == 0) {
                    $orderDetails->product_type = "custome";
                }

                $orderDetails->product_thumbnail = $request->product_thumbnail[$key] ?? null;
                $orderDetails->product_quantity = $request->product_quantity[$key] ?? null;
                $orderDetails->price = $request->product_price[$key] ?? null;
                $orderDetails->save();
            }
        }

        flash(translate('Order Placed successfully'))->success();
        return redirect()->back();
    }
}
