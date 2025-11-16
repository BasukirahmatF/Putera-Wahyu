<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\GeneralService;

class BlogController extends Controller
{
    public function index()
    {
        $posts = Post::where('lang')
            ->where('is_publish', Post::PUBLISH)
            ->orderBy('created_at', 'desc');

        return view('blog', [
            'posts' => $posts->paginate(12),
        ]);
    }

    public function show(Post $post)
    {
        $posts = Post::where('lang')
        ->where('is_publish', Post::PUBLISH)
        ->orderBy('created_at', 'desc')
        ->paginate(12);
        return view('blog-post', [
            'post' => $post,
            'posts' => $posts,
        ]);
        
    }
}
