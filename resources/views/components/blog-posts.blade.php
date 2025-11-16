<!-- resources/views/components/blog-posts.blade.php -->
<section class="w-full mx-auto max-w-7xl grid grid-cols-1 md:grid-cols-2 gap-4 py-2 md:py-5 px-1 mt-10">
    @foreach($posts as $post)
    <div class="hover:-translate-y-2 ease-in duration-150 shadow bg-white border border-gray-200 rounded-lg dark:bg-gray-800 dark:border-gray-700">
        <a href="{{ route('blog.post', $post) }}">
            <img class="rounded-lg w-full h-56 object-fill" src="{{asset($post->cover_image)}}" loading="lazy" alt="" />
        </a>
    </div>
    @endforeach
</section>
<div class="max-w-7xl mx-auto mb-5 px-1">
    {{$posts->links()}}
</div>
