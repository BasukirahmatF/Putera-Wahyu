<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\Post;
use App\Services\AsyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Response;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $query = Post::query()->whereNull(['lang']);

        if ($request->has('q')) {
            $query->where('title', 'like', "%{$request->q}%");
        }

        return inertia('Blog/Index', [
            'query' => $query->orderBy('created_at', 'desc')->paginate(),
        ]);
    }

    public function create()
    {
        return inertia('Blog/Form');
    }
    

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image',
            'is_publish' => 'required|in:0,1',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $file->store('uploads', 'public');

            File::create([
                'name' => $request->title,
                'path' => $file->hashName('uploads'),
            ]);
        }

        $post = Post::create([
            'slug' => Str::slug($request->title),
            'title' => $request->title,
            'is_publish' => $request->is_publish,
            'cover_image' => $file->hashName('uploads'),
        ]);

        AsyncService::async(function () use ($post) {
        });

        return redirect()->route('post.index')
            ->with('message', ['type' => 'success', 'message' => 'Tersimpan']);
    }

    public function edit(Post $post)
    {
        return inertia('Blog/Form', [
            'post' => $post,
        ]);
    }
    

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image',
            'is_publish' => 'required|in:0,1',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $file->store('uploads', 'public');
            $post->cover_image = $file->hashName('uploads');

            File::create([
                'name' => $request->title,
                'path' => $file->hashName('uploads'),
            ]);
        }

        $post->fill([
            'slug' => Str::slug($request->title),
            'title' => $request->title,
            'is_publish' => $request->is_publish,
        ]);

        $post->save();

        AsyncService::async(function () use ($post) {
        });

        return redirect()->route('post.index')
            ->with('message', ['type' => 'success', 'message' => 'Post has beed updated']);
    }

    public function destroy(Post $post)
    {
        $post->delete();
    }
}
