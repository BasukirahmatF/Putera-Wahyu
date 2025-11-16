<?php

namespace App\Http\Controllers;

use App\Models\CarRental;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItemPassenger;
use App\Models\TourPackage;
use App\Services\AsyncService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query()->with(['customer'])->where('order_type', Order::TYPE_ORDER);

        if ($request->q != '') {
            $query->where('order_code', 'like', "%{$request->q}%");
        }

        return inertia('Order/Index', [
            'query' => $query->orderBy('created_at', 'desc')->paginate(),
        ]);
    }

    public function create()
    {
        return inertia('Order/CreateForm', [
            '_date' => now()->format('m-d-Y')
        ]);
    }


    public function showDetailBarcode($order_code)
    {
        $order = Order::where('order_code', $order_code)->with(['items', 'customer'])->firstOrFail();
    
        // dd($order);
        if ($order->scan_count > 0) {
            $message = "Sudah kadarluarsa dan digunakan, tidak berlaku lagi.";
        } else {
            $order->scan_count += 1;
            $order->last_scanned_at = now();
            $order->save();
    
            $message = "Sudah diverifikasi dan sesuai.";
        }
    
        return view('order_detail', [
            'order' => $order,
            'message' => $message,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'payment_status' => 'nullable|numeric',
            'date' => 'required|date',
            'items' => 'required|array',
            'items.*.id' => 'required',
            'items.*.price' => 'required|numeric',
            'items.*.type' => 'required',
        ]);

        DB::beginTransaction();
        $total = 0;

        $customer = Customer::find($request->customer_id);
        $order = Order::create([
            'order_code' => Order::generateCode(),
            'customer_id' => $request->customer_id,
            'total_amount' => $total,
            'order_type' => Order::TYPE_ORDER,
            'date' => now(),
            'payment_channel' => 'Manual',
            'payment_status' => $request->payment_status,
        ]);

        foreach ($request->items as $ritem) {
            $orderItem = null;
            if ($ritem['type'] == 'tour') {
                $orderItem = TourPackage::find($ritem['id']);
            }

            if ($ritem['type'] == 'car') {
                $orderItem = CarRental::find($ritem['id']);
            }

            $item = $order->items()->create([
                'entity_order' => $orderItem::class,
                'entity_id' => $orderItem->id,
                'description' => $orderItem->name,
                'amount' => 2,
                'quantity' => $ritem['qty'],
                'date' => Carbon::parse($request->date)->format('Y-m-d'),
                'item_addtional_info_json' => json_encode($orderItem),
            ]);

            $total += 2  * $ritem['qty'];
            info('total', [$total, 2, $ritem['qty']]);
        }

        $order->update(['total_amount' => 2]);

        DB::commit();

        return redirect()->route('order.index')
            ->with('message', ['type' => 'success', 'message' => 'Item Tersimpan']);
    }

    public function show(Order $order)
    {
        return inertia('Order/Detail', [
            'order' => $order->load(['customer', 'items.passengers']),
        ]);
    }

    public function edit(Order $order)
    {
        return inertia('Order/Form', [
            'order' => $order->load(['customer', 'items']),
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'payment_status' => 'nullable',
            'description' => 'nullable|string',
        ]);

        if ($order->payment_status != $request->payment_status) {
            $order->fill([
                'payment_status' => $request->payment_status,
                'payment_type' => 'Manual|' . $order->payment_type,
            ]);
        }

        $order->description = $request->description;
        $order->save();

        return redirect()->route('order.index')
            ->with('message', ['type' => 'success', 'message' => 'Order telah diperbarui']);
    }

    public function destroy(Order $order)
    {
        $order->delete();
    
        $this->orders = Order::all();
        session()->flash('message', ['type' => 'success', 'message' => 'Order telah dihapus']);
        return redirect()->route('order.index');
    }

   
}
