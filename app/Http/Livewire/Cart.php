<?php

namespace App\Http\Livewire;

use App\Mail\OrderPayment;
use App\Models\Customer;
use App\Models\Membership;
use App\Models\Order;
use App\Services\AsyncService;
use App\Services\GeneralService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use WireUi\Traits\Actions;

class Cart extends Component
{
    use Actions;

    public $carts;

    public $total;

    public $name;

    public $phone;

    public $email;

    public $isAuth = false;

    public $payments = [];

    public $selectedPayment = null;
    public $discountHtml;

    protected $rules = [
        'name' => 'required|string|max:255|min:3',
        'phone' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:9|max:20',
        'email' => 'required|email',
    ];


    public function mount()
    {
        $this->payments = (new GeneralService)->getEnablePayment(auth()->user()?->id);
        $this->selectedPayment = count($this->payments) >= 1 ? $this->payments[0] : null;
        $this->isAuth = auth('customer')->check();

        $membership = Membership::where('id_membership', auth()->user()->id_membership)->first();
        $discount = $membership ? $membership->discount_membership : 0;
        $this->discountHtml = $discount > 0 ? "<span class='discount-persent'> $discount%</span>" : '';
    

        $this->updateTotal();
    }

    public function render()
    {
        return view('livewire.cart');
    }

    public function submit()
    {
        if ($this->selectedPayment == null) {
            $this->dialog()->error('Proses Pembayaran sedang dinonaktifkan');
            return;
        }
        if (! $this->isAuth) {
            $this->validate();
            $order = $this->createOrder();
        } else {
            $order = Order::where([
                ['customer_id', '=', auth('customer')->user()->id],
                ['order_type', '=', Order::TYPE_CART],
            ])->first();

            $this->updateCart();
            $order->update([
                'total_amount' => $this->total,
                'order_type' => Order::TYPE_ORDER,
                'date' => now(),
                'payment_channel' => $this->selectedPayment['name']
            ]);
        }

        AsyncService::async(function () use ($order) {
            Mail::to($order->customer->email)->send(new OrderPayment($order));
        });
        
        
        // redirect()->route('customer.process-payment', $order);
        // $this->dispatch('show-verification-modal');
        
        $this->emit('showVerificationModal');
        return redirect()->route('customer.process-payment', $order);

        // $this->dispatch('show-verification-modal')->redirect()->route('customer.process-payment', $order); 
    }


    public function incrementQty($id)
    {
        $this->carts = collect($this->carts)->map(function ($cart) use ($id) {
            if ($id === $cart['id']) {
                $cart['qty'] += 1;
            }

            return $cart;
        })->toArray();
        $this->updateCart();
    }

    public function decrementQty($id)
    {
        $this->carts = collect($this->carts)->map(function ($cart) use ($id) {
            if ($id === $cart['id'] && $cart['qty'] != 1) {
                $cart['qty'] -= 1;
            }

            return $cart;
        })->toArray();
        $this->updateCart();
    }

    public function removeItem($id)
    {
        $this->carts = collect($this->carts)->filter(function ($cart) use ($id) {
            return $cart['id'] != $id;
        })->all();
        $this->updateCart();

        if (count($this->carts) <= 0) {
            redirect()->route('home.index');
        }
    }

    public function updateCart()
    {
        if ($this->isAuth) {
            $order = Order::where([
                ['customer_id', '=', auth('customer')->user()->id],
                ['order_type', '=', Order::TYPE_CART],
            ])->with(['items'])->first();
    
            if ($order) {
                $order->items()->delete();
    
                foreach ($this->carts as $cart) {
                    $order->items()->create([
                        'entity_order' => $cart['type'],
                        'entity_id' => $cart['id'],
                        'description' => $cart['name'],
                        'amount' => $cart['price'],
                        'quantity' => $cart['qty'],
                        'date' => $cart['date'],
                    ]);
                }
            }
        } else {
            session(['carts' => $this->carts]);
        }
        $this->updateTotal();
    }
    

    public function updateTotal()
    {
        $this->total = 0;
        foreach ($this->carts as $cart) {
            $this->total += $cart['qty'] * $cart['price'];
        }
    }

    public function createOrder()
    {
        $customer = Customer::hardSearch(
            $this->phone,
            $this->email,
            [
                'name' => $this->name,
            ]
        );

        DB::beginTransaction();
        $order = Order::create([
            'order_code' => Order::generateCode(),
            'customer_id' => $customer->id,
            'total_amount' => $this->total,
            'order_type' => Order::TYPE_ORDER,
            'date' => now(),
            'payment_channel' => $this->selectedPayment['name'],
            'description' => $this->description,
        ]);

        foreach ($this->carts as $cart) {
            $order->items()->create([
                'entity_order' => $cart['type'],
                'entity_id' => $cart['id'],
                'name' => $cart['name'],
                'amount' => $cart['price'],
                'quantity' => $cart['qty'],
                'date' => $cart['date'],
            ]);
        }
        DB::commit();
        session()->remove('carts');

        return $order;
    }

    public function setSelectedPayment($index)
    {
        $this->selectedPayment = $this->payments[$index];
    }
}
