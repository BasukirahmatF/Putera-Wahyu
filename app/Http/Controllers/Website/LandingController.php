<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\File;
use App\Models\Page;
use App\Models\Post;
use App\Models\TourPackage;
use App\Models\CarRental;
use App\Services\GeneralService;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use \Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;


class LandingController extends Controller
{
    public function index(Request $request)
    {
        $testimonials = Testimonial::all();

        $posts = Post::where('is_publish', Post::PUBLISH)
            ->where('lang')
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();

        $page = Page::where('key', 'home')->first();
        $cars = CarRental::where('is_publish', CarRental::READY)
        ->orderBy('updated_at', 'desc')
        ->limit(4)
        ->get();
        $date = null; // Mengubah format ke Y-m-d
        $person = $request->input('person');
    
        // Kondisi pencarian jumlah orang
        if ($request->filled('person')) {
            $query->where('capacity', '>=', $request->person);
        }
    
        // Kondisi pencarian berdasarkan tanggal
        if ($request->filled('date')) {
            $date = Carbon::createFromFormat('Y-m-d', $request->date);
            $query->where('available_date', '<=', $date);
        }
    
        $ratings = Testimonial::select('star_rating', DB::raw('count(id) as count'))
            ->groupBy('star_rating')
            ->get();

        $total = $ratings->sum('count');

        // Menghitung rata-rata keseluruhan rating
        $overallAverage = $ratings->reduce(function ($carry, $item) use ($total) {
            return $carry + ($item->star_rating * $item->count);
        }, 0) / $total;

        // Membulatkan rata-rata keseluruhan ke dua desimal
        $overallAverage = round($overallAverage, 2);

   
        
        return view('home', [
            'testimonials' => $testimonials,
            'posts' => $posts,
            'faqs' => Faq::orderBy('order', 'asc')->limit(4)->get(),
            'images' => File::where('show_on', '!=', 0)->orderBy('show_on', 'asc')->get(),
            'packages' => TourPackage::where('is_publish', TourPackage::PUBLISH)->orderBy('updated_at', 'desc')->limit(4)->get(),
            'date' => $date,
            'person' => $person,
            'cars' => $cars,  // Ini adalah hasil paginate
            'valuediskon' => TourPackage::where('is_publish', TourPackage::PUBLISH)->where('diskon', '>', 0)->limit(4)->get(),
            'displaycity' => TourPackage::where('is_publish', TourPackage::PUBLISH)->orderBy('location_package', 'desc')->get()->groupBy('location_package'),
            'overallAverage' => $overallAverage, 
            'total' =>$total,
            'page' => $page,
            'request' => $request,
        ]);
    }

    public function acceptCookie()
    {
        $cookie = cookie('accept', 'agree', 1 * (24 * 60 * 365));

        return response('Ok')->cookie($cookie);
    }
}
