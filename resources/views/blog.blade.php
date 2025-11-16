@extends('layouts.home')

@section('content')
    <section class="w-full min-h-[160px] relative flex flex-col items-center justify-center">
        <img src="{{asset( $setting->getSlides()[rand(0, count($setting->getSlides()) - 1)] )}}" loading="lazy" class="w-full brightness-75 h-full rounded object-cover blur-[1px] absolute top-0" alt="...">
        <div class="relative text-white text-center space-y-2">
            <h1 class="text-4xl md:text-4xl font-semibold outlined-black">Penawaran Khusus Yang Hemat di Kantong</h1>
            <p class="md:text-lg text-xs">
                Jangan lewatkan kesempatan untuk Jelajahi lebih jauh, rasakan lebih banyak, dan buat momen-momen berharga Anda.</p>
        </div>
    </section>
    <x-blog-posts :posts="$posts" />
@endsection
