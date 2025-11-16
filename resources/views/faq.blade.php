@extends('layouts.home')
@section('title')
    Pusat Bantuan - 
@endsection
@section('content')
    <section class="w-full min-h-[140px] relative flex flex-col items-center justify-center">
        <img src="{{asset( $setting->getSlides()[rand(0, count($setting->getSlides()) - 1)] )}}" class="w-full brightness-75  h-full rounded object-cover blur-[1px] absolute top-0" alt="...">
        <div class="relative text-white text-center space-y-2">
            <h1 class="text-3xl md:text-3xl font-semibold outlined-black">Pusat Bantuan</h1>
        </div>
    </section>

    <section class="w-full mx-auto max-w-7xl grid grid-cols-1 px-3 py-5 md:px-5 md:py-7">
        <div class="space-y-4 min-h-[300px]">
            <article class="space-y-4 max-w-6xl mx-auto">
                <div class="relative mx-auto w-full py-6">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg aria-hidden="true" class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path></svg>
                    </div>
                    <form action="{{ route('page.faq_search') }}">
                    <input type="text" id="simple-search" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-custom-yellow block w-full pl-10 p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" placeholder="Ketik topik yang ingin anda cari" name="q" value="{{ $q }}"/>
                    </form>
                </div>
                <div class="flex flex-col mb-2 p-2 shadow-md rounded-md" id="accordion-collapse" data-accordion="collapse">
                    @foreach($faqs as $index => $faq)
                    <button type="button" class="w-full border-b-1 inline-flex justify-between py-2 px-3 items-center" id="accordion-collapse-heading-{{$index}}" data-accordion-target="#accordion-collapse-body-{{$index}}" aria-expanded="false" aria-controls="accordion-collapse-body-1">
                        <p class="font-medium md:text-md text-sm text-gray-600 text-left">{{ $faq->question }}<p>
                        <svg class="w-6 h-6 fill-custom-yellow" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.75a.744.744 0 0 1-.53-.22l-7-7a.75.75 0 0 1 1.06-1.06L12 14.939l6.47-6.469a.75.75 0 0 1 1.06 1.06l-7 7a.744.744 0 0 1-.53.22Z"></path>
                        </svg>
                    </button>
                    <div id="accordion-collapse-body-{{$index}}" class="hidden" aria-labelledby="accordion-collapse-heading-{{$index}}">
                        <div class="px-4 py-2 font-light border border-b-0 border-t-0 border-gray-200 h-full">
                            <p class="text-sm text-justify leading-normal md:text-md text-primary font-product">
                                {!! $faq->answer !!}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </article>
        </div>
    </section>
@endsection
