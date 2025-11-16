<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\File;
use App\Models\Page;
use App\Models\About;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show(Page $page)
    {

        return view('page', [
            'page' => $page,
        ]);
    }

    public function faq()
    {
        $query = Faq::query();

        $page = Page::where('key', 'faq')->first();
        return view('faq', [
            'faqs' => $query->orderBy('order', 'asc')->get(),
            'q' => "",
            'page' => $page,
        ]);
    }

    public function faq_search(Request $request)
    {
        $query = Faq::query();

        if ($request->has('q')) {
            $query->where('question', 'like', "%$request->q%")
                ->orWhere('answer', 'like', "%$request->q%");
        }

        $page = Page::where('key', 'faq')->first();
        return view('faq', [
            'faqs' => $query->orderBy('order', 'asc')->get(),
            'q' => $request->q,
            'page' => $page,
        ]);
    }

    public function gallery()
    {
        return view('gallery', [
            'images' => File::orderBy('updated_at', 'desc')->paginate(),
        ]);
    }
    public function about()
    {
        return view('about');
    }
    public function reward()
    {
        return view('reward');
    }
}
