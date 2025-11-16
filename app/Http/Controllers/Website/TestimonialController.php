<?php

// app/Http/Controllers/Website/TestimonialController.php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestimonialController extends Controller
{
        public function index(Request $request)
        {
            $testimonials = Testimonial::all();
            return view('testimonial', ['testimonials' => $testimonials]);
        }

    public function store(Request $request)
    {
        
        $request->validate([
            'description_testimonial' => 'required|string',
            'star_rating' => 'required|string'
        ]);
         // Memeriksa apakah pengguna terautentikasi sebagai customer
         if (!Auth::check() || !Auth::user() instanceof Customer) {
            return redirect()->route('customer.login'); // Mengarahkan ke halaman login jika bukan customer
        }

        $customer = Auth::user(); // Assuming the customer is authenticated
        $star_rating = [];
        $testimonial = $customer->testimonials()->create([
            'description_testimonial' => $request->input('description_testimonial'),
            'star_rating' => $request->input('star_rating'),
        ]);
        return redirect()->route('home.index');
    }

    public function rated()
    {
            return view('home', ['total' => $total]);            
    }
}
