<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\TourPackage;
use Illuminate\Http\Request;

class TourPackageController extends Controller
{
    public function index(Request $request)
    {
        $query = TourPackage::where('is_publish', TourPackage::PUBLISH);
    
        if ($request->has('price_filter')) {
            $priceFilter = $request->input('price_filter');
    
            if ($priceFilter == '') {
            }elseif ($priceFilter == 0) {
                // Urutkan berdasarkan harga tertinggi
                $query->orderBy('total_harga', 'desc');
            } elseif ($priceFilter == 1) {
                // Urutkan berdasarkan harga termurah
                $query->orderBy('total_harga', 'asc');
            } elseif ($priceFilter == 2) {
                // Filter berdasarkan diskon
                $query->where('diskon', '>', 0);
            }
        } 
        $cities = TourPackage::pluck('location_package')->unique();

        if ($request->city_filter != "") {
            $cityFilter = $request->input('city_filter');
            // Filter berdasarkan kota
            $query->where('location_package', '=', $cityFilter);
        }
    
        $packages = $query->orderBy('updated_at', 'desc')->paginate(); // Menggunakan paginate() untuk hasil paginasi
    
        $page = Page::where('key', 'tour-package')->first();
        $packageTitles = TourPackage::pluck('name')->unique();
        $resultsFound = count($packages) > 0; // Menggunakan hasil dari query builder
    
        return view('packages', [
            'packages' => $packages, // Mengirim hasil query builder ke tampilan
            'page' => $page,
            'packageTitles' => $packageTitles,
            'resultsFound' => $resultsFound,
            'cities' => $cities,
            'price_filter' => $request->price_filter,
            'city_filter' => $request->city_filter
        ]);
    }
    
  
    public function filtering(Request $request)
    {
    // Inisialisasi query
    $packages = TourPackage::query();

    // Filter berdasarkan title jika title dipilih
    if ($request->has('name')) {
        $name = $request->input('name');
        $packages->where('name', 'LIKE', "%$name%");
    }

    // Eksekusi query dan ambil hasilnya
    $packages = $packages->get();
    $resultsFound = count($packages) > 0;
    // Ambil daftar judul paket dari database
    $packageTitles = TourPackage::pluck('name')->unique();
    $cities = TourPackage::pluck('location_package')->unique();


     // Return view dengan data tambahan
    return view('packages', compact('packages', 'packageTitles', 'resultsFound', 'cities'))
        ->with('price_filter', $request->input('price_filter'))
        ->with('city_filter', $request->input('city_filter'));
    }

    
    public function show(TourPackage $package)
    {
        
        return view('package-detail', [
            'package' => $package->load(['images']),
        ]);
    }
}
