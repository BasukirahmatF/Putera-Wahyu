<?php

namespace App\Http\Livewire;

use App\Models\Order;
use App\Models\TourPackage;
use App\Models\UnavailableDate;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use WireUi\Traits\Actions;

class PackageItem extends Component
{
    use Actions;

    public $package;

    public $quantity;

    public $date;

    public $total;

    public $price;

    public function mount()
    {
        $this->date = null;
        $this->quantity = 0; 
    }

    public function render()
    {
        return view('livewire.package-item');
    }

    public function increment()
    {
        if ($this->quantity == 0) {
            $this->quantity = 4; // Loncat langsung ke 4 jika sebelumnya 0
        } else {
            $this->quantity += 1; // Tambah seperti biasa
        }
        $this->checkTotal();
    }

    public function decrement()
    {
        if ($this->quantity > 4) {
            $this->quantity -= 1; // Kurangi seperti biasa
        } elseif ($this->quantity == 4) {
            $this->quantity = 0; // Kembali ke 0 jika mencapai 4
        } else {
            session()->flash('error', 'Minimal pembelian adalah 4 orang.');
        }
        $this->checkTotal();
    }

    public function checkTotal()
    {
        $this->total = $this->package->total_harga * $this->quantity;
    }
    public function addCart()
    {
        if ($this->quantity < 4) {
            session()->flash('error', 'Tentukan Jumlah Orang.');
            return;
        }
        if (empty($this->date)) {
            session()->flash('error', 'Tanggal Belum Dipilih.');
            return;
        }
       
        $check = UnavailableDate::whereDate('close_date', $this->date)->first();
        if ($check) {
            session()->flash('error', 'Tanggal Tidak Tersedia.');

            return;
        }
        if (Auth::guard('customer')->check()) {
            $this->addUser();
        } else {
            $this->addGuest();
        }
        $this->checkTotal();
        redirect()->route('customer.cart');
    }
  
    public function addUser()
    {
        $cart = Order::where([
            ['customer_id', '=', auth('customer')->user()->id],
            ['order_type', '=', Order::TYPE_CART],
        ])->with(['items'])->first();

        if ($cart != null) {
            $item = $cart->items->where('entity_id', $this->package->id)->first();
            if ($item != null) {
                $item->update([
                    'quantity' => $this->quantity,
                    'amount' => $this->package->total_harga,
                    'date' => $this->date,
                ]);
            } else {
                $cart->items()->create([
                    'entity_order' => TourPackage::class,
                    'entity_id' => $this->package->id,
                    'description' => $this->package->order_detail,
                    'amount' => $this->package->total_harga,
                    'quantity' => $this->quantity,
                    'date' => $this->date,
                ]);
            }
        } else {
            $cart = Order::create([
                'order_code' => Order::generateCode(),
                'customer_id' => auth('customer')->user()->id,
                'order_type' => Order::TYPE_CART,
                'description' => $this->package->order_detail

            ]);
            $cart->items()->create([
                'entity_order' => TourPackage::class,
                'entity_id' => $this->package->id,
                'description' => $this->package->order_detail,
                'amount' => $this->package->total_harga,
                'quantity' => $this->quantity,
                'date' => $this->date,
            ]);
        }
    }

    public function addGuest()
    {
        $carts = session('carts') ?? [];

        if (count($carts) > 0) {
            try {
                $isExists = $carts[$this->package->id];
                if ($isExists != null) {
                    $carts[$this->package->id] = [
                        'qty' => $this->quantity,
                        'type' => TourPackage::class,
                        'date' => $this->date,
                        'price' => $this->package->total_harga,
                    ];
                }
            } catch (\Exception $e) {
                $carts = array_merge($carts, [
                    $this->package->id => [
                        'qty' => $this->quantity,
                        'type' => TourPackage::class,
                        'date' => $this->date,
                        'price' => $this->package->total_harga,
                    ],
                ]);
            }
        } else {
            $carts = [$this->package->id => [
                'qty' => $this->quantity,
                'type' => TourPackage::class,
                'date' => $this->date,
                'price' => $this->package->total_harga,
            ]];
        }

        session(['carts' => $carts]);
    }
}
