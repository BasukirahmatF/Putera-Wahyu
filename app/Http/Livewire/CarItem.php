<?php

namespace App\Http\Livewire;

use App\Models\CarRental;
use App\Models\Order;
use App\Models\UnavailableDate;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use WireUi\Traits\Actions;

class CarItem extends Component
{
    use Actions;

    public $car;

    public $date;

    public $description;

    public function render()
    {
        return view('livewire.car-item');
    }

    public function addCart()
    {
        $check = UnavailableDate::whereDate('close_date', $this->date)->where(null);
        if ($check->exists()) {
            $this->dialog()->error('Mohon Maaf!', 'Tanggal Tidak Tersedia');

            return;
        }

        if (Auth::guard('customer')->check()) {
            $this->user();
        } else {
            $this->guest();
        }

        redirect()->route('customer.cart');
    }

    // public function guest()
    // {
    //     $carts = session('carts') ?? collect();
    //     if (!($carts instanceof \Illuminate\Support\Collection)) {
    //         $carts = collect($carts);
    //     }

    //     if (count($carts) > 0) {
    //         try {
    //             if ($carts->has($this->car->id)) {
    //                 $current = $carts->get($this->car->id);
    //                 $current['qty'] += 1;
    //                 $carts->put($this->car->id, $current);
    //             }
    //         } catch (\Exception $e) {
    //             $carts->put($this->car->id, [
    //                 'qty' => 1,
    //                 'type' => CarRental::class,
    //                 'date' => $this->date,
    //                 'description' => $this->description
    //             ]);            }
    //     } else {
    //         $carts = [$this->car->id => ['qty' => 1, 'type' => CarRental::class, 'date' => $this->date, 'description' => $this->description]];
    //     }

    //     session(['carts' => $carts->toArray()]);

    //     return $carts;
    // }
    public function guest()
    {
    $carts = session('carts') ?? collect();
    if (!($carts instanceof \Illuminate\Support\Collection)) {
        $carts = collect($carts);
    }

    if (count($carts) > 0) {
        try {
            if ($carts->has($this->car->id)) {
                $current = $carts->get($this->car->id);
                $current['qty'] += 1;
                $carts->put($this->car->id, $current);
            }
        } catch (\Exception $e) {
            $carts->put($this->car->id, [
                'qty' => 1,
                'type' => CarRental::class,
                'date' => $this->date,
                'description' => $this->description
            ]);
        }
    } else {
        $carts = collect([$this->car->id => ['qty' => 1, 'type' => CarRental::class, 'date' => $this->date, 'description' => $this->description]]);
    }

    session(['carts' => $carts->toArray()]);

    return $carts;
    }

    public function user()
    {
        $cart = Order::where([
            ['customer_id', '=', auth('customer')->user()->id],
            ['order_type', '=', Order::TYPE_CART],
        ])->with(['items'])->first();

        if ($cart != null) {
            $item = $cart->items->where('entity_id', $this->car->id)->first();
            if ($item != null) {
                $item->update(['quantity' => $item->quantity + 1]);
            } else {
                $cart->items()->create([
                    'entity_order' => CarRental::class,
                    'entity_id' => $this->car->id,
                    'description' => $this->car->order_detail,
                    'amount' => $this->car->price,
                    'quantity' => 1,
                    'date' => $this->date,
                ]);
            }
        } else {
            $cart = Order::create([
                'order_code' => Order::generateCode(),
                'customer_id' => auth('customer')->user()->id,
                'order_type' => Order::TYPE_CART,
                'description' => $this->car->order_detail
            ]);
            $cart->items()->create([
                'entity_order' => CarRental::class,
                'entity_id' => $this->car->id,
                'description' => $this->car->order_detail,
                'amount' => $this->car->price,
                'quantity' => 1,
                'date' => $this->date,
            ]);
        }

        $carts = [];
        foreach ($cart->items()->get() as $item) {
            $carts[$item['entity_id']] = ['qty' => $item['quantity'], 'type' => CarRental::class, 'date' => $this->date];
        }

        return $carts;
    }
}
