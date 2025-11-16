@extends('layouts.home')
<style>
    #header, #footer {
    display: none;
}
</style>
@section('meta')
<meta name="description" content="{{ $page->meta_tag }}">
<meta name="keywords" content="{{ $page->meta_tag }}">
@endsection

@section('content')
    <section class="w-full md:min-h-[140px] min-h-[60px] relative flex flex-col items-center justify-center">
        @if (count($setting->getSlides()) > 0)
        <img src="{{asset( $setting->getSlides()[rand(0, count($setting->getSlides()) - 1)] )}}" class="w-full brightness-75  h-full rounded object-cover blur-[1px] absolute top-0" alt="...">
        @else
        @endif
    </section>
    <section class="w-full mx-auto max-w-7xl grid grid-cols-1 px-3 py-5 md:px-5 md:py-7">
        {{-- <div class="flex items-center px-4">
            <a href="{{ route('home.index') }}" class="items-center -ml-1 flex place-items-center place-content-center focus:outline-none focus:border-neutral-light1 focus:ring focus:ring-bg-neutral-light1 transition">
                <p class="underline-offset-2 hover:text-blue-600 hover: ml-2 text-base font-semibold">Kembali</p>
            </a>
        </div> --}}
        <div class=" space-y-2">
            <article class="space-y-4">
                <h2 class="text-xl md:text-3xl leading-tight font-bold line-clamp-2">{{$page->title}}</h2>
                <p>
                    {!! $page->body !!}
                </p>
            </article>
        </div>
    </section>
@endsection