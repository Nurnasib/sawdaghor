<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\AgentOrder;
use App\Models\Category;
use App\Models\DistributerCommission;
use App\Models\Distributor;
use App\Models\DistributorOrder;
use App\Models\Orderdetails;
use App\Models\Product;
use App\Models\User;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Storage;
use Str;
use Validator;

class AgentOrderController extends Controller
{
    public function addMessage(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);


        $order = AgentOrder::findOrFail($id);
        $distributer = User::find($order->assign_id);
        $commission = 0;
        if ($distributer) {
            if ($order) {
                foreach ($order->orderdetails as $orderdetails) {
                    if ($orderdetails->product) {
                        $product = $orderdetails->product;
                        // Get the fixed sales commission
                        $fixedCommission = (int) $distributer->distributor_type == "Super_Distributor" ?  $product->super_distributor_commission:$product->distributor_commission;
                        // Calculate the total commission for the salesperson
                        $commission += $fixedCommission;
                    }
                }
            }
        }
        if ($request->message == "Received") {
            if ($commission > 0) {
                $checkcommision = DistributerCommission::where("type", "agent")->where("table_id", $id)->first();
                if (!$checkcommision) {
                    $salesCommission = new DistributerCommission();
                    $salesCommission->type = "agent";
                    $salesCommission->table_id = $id;
                    $salesCommission->user_id = $order->assign_id;
                    $salesCommission->amount = $commission;
                    $salesCommission->save();
                }
            }
        }

        $order->agent_message = $request->message;
        $order->save();

        flash(translate('Message added successfully'))->success();
        return back();
    }

    public function list()
    {
        if (auth()->user()->user_type == 'agent') {
            $orders = AgentOrder::where('agent_id', auth()->user()->id)->get();
        } elseif (auth()->user()->user_type == 'admin') {
            $orders = AgentOrder::all();
        } elseif (auth()->user()->user_type == 'staff') {
            $orders = AgentOrder::where('staff_id', auth()->user()->id)->get();
        }

        return view('backend.agent.index', compact('orders'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = AgentOrder::findOrFail($id);
        $order->status = $request->input('status');
        $order->approved_by = auth()->user()->user_type;
        $order->save();

        return redirect()->back()->with('success', 'Order status updated successfully');
    }
    public function updateStatus2(Request $request, $id)
    {
        $order = DistributorOrder::findOrFail($id);
        $order->status = $request->input('status');
        $order->approved_by = auth()->user()->user_type;
        $order->save();

        return redirect()->back()->with('success', 'Order status updated successfully');
    }

    public function generatePDF($id)
    {
        // Retrieve the user by ID
        $users = User::find($id);

        // Check if the user exists
        if (!$users) {
            abort(404, 'User not found');
        }

        $qrCode = base64_encode(QrCode::format('svg')->size(200)->generate(
            'User Information: ' . PHP_EOL .
                'Name: ' . $users->name . PHP_EOL .
                'Email: ' . $users->email . PHP_EOL .
                'Phone: ' . $users->phone . PHP_EOL .
                'Distributor Name: ' . ($users->distributor->name ?? 'N/A') . PHP_EOL .
                'Company Name: ' . ($users->company_name ?? 'N/A') . PHP_EOL .
                'Company Owner Phone: ' . ($users->company_owner_phone ?? 'N/A') . PHP_EOL .
                'Company Address: ' . ($users->company_address ?? 'N/A') . PHP_EOL .
                'Business Type: ' . $users->business_type . PHP_EOL .
                'Date of Birth: ' . $users->Date_of_birth
        ));

        // Generate PDF
        $pdf = PDF::loadView('backend.agent.pdf', compact('users', 'qrCode'));

        return $pdf->download('user_details.pdf');
    }


    public function show($id)
    {
        $order = AgentOrder::findOrFail($id);
        // dd($order);
        $categories = Category::all();

        $productsQuery = Product::query();
        $products = $productsQuery->paginate(12);
        $distributers = User::where("user_type", "Distributor")->get();
        return view('backend.agent.show', compact('order', 'categories', 'products', "distributers"));
    }
    public function agendPay($id)
    {
        $distributor = User::find($id);
        return view('backend.staff.staffs.distributor', compact('distributor'));
    }
    public function reject(Request $request, $id)
    {
        $order = AgentOrder::findOrFail($id);
        $order->status = 'Reject';
        $order->save();
        return response()->json($order);
    }
    public function assigndistributor(Request $request, $id)
    {
        $order = AgentOrder::findOrFail($id);
        $order->assign_id = $request->status;
        $order->save();
        flash(translate('Order Updated successfully'))->success();
        return back();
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
        $products = $productsQuery->get();
        return view('backend.agent.edit', compact('order', 'categories', 'products'));
    }

    public function updateagentl(Request $request, $id)
    {
        $order = AgentOrder::findOrFail($id);
        $order->status = 'processing';
        $order->save();

        $currentOrderDetails = OrderDetails::where('order_id', $order->id)->get();

        $oldOrderIds = $request->removed_items ?? [];

        foreach ($currentOrderDetails as $orderDetail) {
            if (!in_array($orderDetail->id, $oldOrderIds)) {
                $orderDetail->delete();
            }
        }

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

        if ($request->has('product_id')) {
            foreach ($request->product_id as $key => $newprice) {
                $orderDetails = new OrderDetails();
                $orderDetails->product_name = $request->product_name[$key] ?? null;
                $orderDetails->order_id = $order->id;
                $orderDetails->products_id = $newprice ?? 0;
                $orderDetails->product_unit = $request->productunit[$key] ?? null;
                $orderDetails->product_quantity = $request->productqty[$key] ?? null;
                $orderDetails->price = $request->producttotal[$key] ?? null;
                $orderDetails->save();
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

        //    dd($request->all());
        $orderNumber = "ORDER" . rand(10000, 99999);
        $orderDate = Carbon::now()->format('Y-m-d'); // Fixed the format
        $agentId = auth()->user()->id;

        $order = new AgentOrder();
        $order->order_number = $orderNumber;
        $order->order_note = $request->note;
        $order->order_date = $orderDate;
        $order->agent_id = auth()->user()->id;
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
                $orderDetails->product_name = $item ?? null;
                $orderDetails->order_id = $order->id;
                $orderDetails->product_category = $request->product_category[$key] ?? null;
                $orderDetails->price = $request->product_price[$key] ?? null;
                $orderDetails->products_id = $request->product_id[$key] ?? null;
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
                if ($request->product_id[$key] == 0) {
                    $orderDetails->product_type = "custome";
                }

                $orderDetails->product_thumbnail = $request->product_thumbnail[$key] ?? null;
                $orderDetails->product_quantity = $request->product_quantity[$key] ?? null;
                // $orderDetails->price = $request->price[$key] ?? null;


                $orderDetails->save();
            }
        }
        flash(translate('Order Placed successfully'))->success();


        return redirect()->back();
    }

    public function profile()
    {
        $data = auth()->user();
        return view('backend.agent.profile', compact("data"));
    }
}
