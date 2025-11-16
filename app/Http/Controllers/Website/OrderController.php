<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Mail\OrderInvoice;
use App\Models\CarRental;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Setting;
use App\Models\TourPackage;
use App\Models\Membership;
use App\Services\AsyncService;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


class OrderController extends Controller
{
    public function index()
    {
        $cart = [];
        if (auth('customer')->check()) {
            $order = Order::where([
                ['customer_id', '=', auth('customer')->user()->id],
                ['order_type', '=', Order::TYPE_CART],
            ])->with(['items'])->first();
            
            
            if ($order != null) {
                foreach ($order->items as $item) {
                    
                    $cart[$item['entity_id']] = [
                        'qty' => $item['quantity'],
                        'description' => $item['description'],
                        'type' => $item['entity_order'],
                        'date' => $item['date'],
                        'price' => $item['amount']
                    ];
                }
            }
        } else {
            return redirect()->to('/login');
        }

        $carts = collect($cart)->map(function ($cart, $id) {
            $membership  = Membership::where([
                ['id_membership', '=', auth()->user()->id_membership]
            ])->first()->toArray();    
    
            $entity = $cart['type']::find($id);

            if ($entity instanceof CarRental) {
                $detail = $entity->detail($cart['date']);
                $cover_image = $entity->cover_image;
                $price = $entity->price;
            }
            if ($entity instanceof TourPackage) {
                $detail = $entity->detail($cart['date'], $cart['price']);
                $cover_image = $entity->cover_image;
                $price = $cart['price'];
            }

            if ($entity == null) {
                return;
            }
            
            return [
                'id' => $entity->id,
                'name' => $entity->order_detail,
                'detail' => $detail,
                'price' => $price-($price / 100 * $membership['discount_membership']),
                'qty' => $cart['qty'],
                'type' => $cart['type'],
                'date' => $cart['date'],
                'cover_image' => $cover_image
            ];
        });

        $carts = $carts->filter(function ($item) {
            if ($item != null) {
                return $item;
            }
        });

        session(['carts' => $carts]);

        return view('cart', [
            'carts' => $carts,
        ]);
    }

    public function payment(Request $request, Order $order)
    {
        if ($order->payment_channel == Setting::PAYMENT_MIDTRANS) {
            if ($order->payment_token == null) {
                $token = (new MidtransService($order, Setting::getByKey('midtrans_server_key')))->getSnapToken();
                $order->update(['payment_token' => $token]);
            } else {
                $token = $order->payment_token;
            }

            return view('payment.midtrans', [
                'order' => $order,
                'snap_token' => $token,
            ]);
        }

        return redirect()->route('customer.orders')
            ->with('message', ['type' => 'error', 'message' => 'Pembayaran Pesanan tidak dikonfigurasi']);
    }

    public function payment_update(Request $request, Order $order)
    {
        DB::beginTransaction();
        $order->update([
            'payment_status' => $request->payment_status,
            'payment_response' => json_encode($request->result),
            'payment_type' => $request->result['payment_type'],
        ]);

        if ($order->payment_status == Order::PAYMENT_SUCESS) {
            AsyncService::async(function () use ($order) {
                Mail::to($order->customer->email)->send(new OrderInvoice($order));
            });
        }

        DB::commit();

        return response()->json([
            'show' => route('customer.order', $order),
        ]);
    }

    public function payment_notification(Request $request)
    {
        DB::beginTransaction();
        $order = Order::where('id', $request->order_id)->first();

        if ($order != null && $order->payment_status != Order::PAYMENT_SUCESS) {
            $order->fill([
                'payment_response' => json_encode($request->all()),
                'payment_type' => $request->result['payment_type'],
            ]);

            if ($request->transaction_status == 'settlement' || $request->transaction_status == 'capture') {
                $order->fill(['payment_status' => Order::PAYMENT_SUCESS]);
                AsyncService::async(function () use ($order) {
                    Mail::to($order->customer->email)->send(new OrderInvoice($order));
                });
            } elseif ($request->transaction_status == 'pending') {
                $order->fill(['payment_status' => Order::PAYMENT_PENDING]);
            } else {
                $order->fill(['payment_status' => Order::PAYMENT_ERROR]);
            }

            $order->save();
        }

        DB::commit();

        return response()->json([
            'status' => 'ok',
            'order' => $order,
        ]);
    }

    public function show(Order $order)
    {
        if (!Auth::check() || !Auth::user() instanceof Customer) {
            return redirect()->route('customer.login');
        }

        $this->checkMembership(); 

        $url = route('order_detail_barcode', ['order_code' => $order->order_code]); 
        $qrCode = QrCode::size(80)->generate($url);

        return view('order', [
            'order' => $order->load(['items', 'customer']),
            'qrCode' => $qrCode,
        ]);
    }

    public function showDetailBarcode($order_code)
{
    $order = Order::where('order_code', $order_code)->with(['items', 'customer'])->firstOrFail();

    if ($order->scan_count > 0) {
        $message = "Sudah kadarluarsa dan digunakan, tidak berlaku lagi.";
    } else {
        $order->scan_count += 3;
        $order->last_scanned_at = now();
        $order->save();

        $message = "Sudah diverifikasi dan sesuai.";
    }

    return view('order_detail', [
        'order' => $order,
        'message' => $message,
    ]);
}
    // public function showDetailBarcode($order_code)
    // {
    //     $order = Order::where('order_code', $order_code)->with(['items', 'customer'])->firstOrFail();
    //     // dd($order);
    //     return view('order_detail', ['order' => $order]);
    // }
    

    // public function show(Order $order)
    // {
    //     $this->checkMembership(); 

    //     $data = $order;
    //     $qrCode = QrCode::size(200)->generate($order->order_code);
    //     // dd($qrCode);
        
    //     return view('order', 
    //     [
    //         'order' => $order->load(['items', 'customer']),
    //         'qrCode' => $qrCode,

    //     ]);

    //     // return view('order', [
    //     //     'order' => $order->load(['items', 'customer']),
    //     // ]);
    // }
    
    // public function showDetailBarcode(Order $order)
    // {
    //     return view('order_detail');
    // }

    private function checkMembership(){
        DB::beginTransaction();
        $order = Order::where([
            ['customer_id', '=', auth('customer')->user()->id],
            ['payment_status', '=', 1],
        ])->get()->toArray();
        $countOrders = count($order);
        
        $customer = Customer::where([['id', '=', auth('customer')->user()->id]])->first();
        
        if($countOrders < 2){
            $customer->update(['id_membership' => 1]);
            auth()->user()->id_membership = 1;
        }elseif($countOrders >= 2 && $countOrders < 3){
            $customer->update(['id_membership' => 2]);
            auth()->user()->id_membership = 2;
        }elseif($countOrders >= 4 && $countOrders < 5){
            $customer->update(['id_membership' => 3]);
            auth()->user()->id_membership = 3;
        }elseif($countOrders >= 7){
            $customer->update(['id_membership' => 4]);
            auth()->user()->id_membership = 4;
        }
        DB::commit();
    }

    public function orders()
    {
        $user = Auth::guard('customer')->user();
        $orders = Order::where('customer_id', $user->id)->where('order_type', Order::TYPE_ORDER);
        $this->checkMembership();

        return view('customer.order', [
            'orders' => $orders->orderBy('payment_status', 'asc')->orderBy('created_at', 'desc')->paginate(),
        ]);
    }

}
