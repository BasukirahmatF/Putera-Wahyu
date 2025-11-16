@extends('layouts.home')
@section('title')
    Galeri - 
@endsection
@push('style')
<link rel="stylesheet" href="/magnific-popup/app.css">
@endpush
@push('script')
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<script src="/magnific-popup/app.js"></script>

<script>
    $(document).ready(function() {
        $('.parent-container').magnificPopup({
            delegate: 'figure',
            type: 'image',
            gallery:{
                enabled: true,
                duration: 300, 
                easing: 'ease-in-out', 
            }
        });
    });
</script>
@endpush

@section('content')
    <section class="w-full min-h-[140px] relative flex flex-col items-center justify-center">
        <img src="{{asset( $images[rand(0, count($images) - 1)]['path_url'] )}}" loading="lazy" class="w-full brightness-75  h-full rounded object-cover blur-[1px] absolute top-0" alt="...">
        <div class="relative text-white text-center space-y-2">
            <h1 class=" text-4xl md:text-6xl font-semibold outlined-black">Inspiring your holiday</h1>
            <p class="text-base md:text-lg">Explore fun, culture and more</p>
        </div>
    </section>
    <div class="max-w-7xl mx-auto mb-3 px-1 mt-6">
        {{$images->links()}}
    </div>
    <section class="w-full mx-auto max-w-7xl grid grid-cols-1 md:grid-cols-4 gap-2 md:gap-4 py-2 md:py-5 px-1 parent-container">
        @foreach($images as $index => $image)
        <figure class="relative transition-all duration-300 cursor-pointer filter  grayscale hover:grayscale-0" href="{{ $image->path_url }}">
            <img class="rounded-lg object-cover h-full w-full" src="{{ $image->path_url }}" loading="lazy" alt="{{ $image->name }}"/>
        </figure>
        @endforeach
    </section>
 
@endsection
