<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TourPackage;
use App\Models\Suggestion;
 // Sesuaikan ini dengan model Anda

class SuggestionsController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('query');

        // Ambil daftar "name" dari database yang cocok dengan query
        $suggestions = TourPackage::where('name', 'like', '%' . $query . '%')
            ->pluck('name');

        return response()->json(['suggestions' => $suggestions]);
    }
}

