<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Response;

class GeneralController extends Controller
{
    public function index(): Response
    {
        $order_total = Order::count();
        $order_today = Order::whereDate('created_at', now())->count();
        $order_pending = Order::where('payment_status', Order::PAYMENT_PENDING)->count();
        $orders = Order::latest()->take(5)->get(['id', 'order_code', 'customer_id', 'created_at', 'payment_status']);

        return inertia('Dashboard', [
            'order_total' => $order_total,
            'order_today' => $order_today,
            'order_pending' => $order_pending,
            'orders' => $orders,

        ]);
    }

    public function indev(): Response
    {
        return inertia('Dev');
    }

    public function upload(Request $request)
    {
        $request->validate(['image' => 'required|file']);
        $file = $request->file('image');
        $file->store('uploads', 'public');

        $uploaded = File::create([
            'path' => $file->hashName('uploads'),
        ]);

        return response()->json([
            'id' => $uploaded->id,
            'url' => asset($file->hashName('uploads')),
        ]);
    }
}
