@extends('layouts.home')

@section('content')

  
    <div class="w-full max-w-7xl mx-auto h-fit md:px-6 px-2 md:mt-4 mt-2 transition-all">
                        <div id="default-carousel" class="relative w-full" data-carousel="slide">
                            <div class="relative h-[12rem] md:h-[28rem]  overflow-hidden rounded-lg">
                                @foreach ($posts as $index => $post)
                                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                                        <a href="{{ route('blog.post', $post) }}">
                                            <img src="{{ asset($post->cover_image) }}" class="md:object-cover absolute block w-auto h-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2 rounded-md"
                                                loading="lazy" alt="{{ $post->title }}" />
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                            <div class="absolute z-30 flex -translate-x-1/2 bottom-5 left-1/2 space-x-3 rtl:space-x-reverse">
                                @foreach ($posts as $index => $post)
                                    <button type="button" class="md:w-4 w-3 md:h-2 h-1 rounded-md" aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                                        aria-label="Slide {{ $index + 1 }}" data-carousel-slide-to="{{ $index }}"></button>
                                @endforeach
                            </div>
                            <button type="button" class="hidden absolute top-0 start-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-prev>
                                <svg class="stroke-gray-300 fill-white" width="48" height="48" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm1.53 12.47a.75.75 0 1 1-1.06 1.06l-3-3a.749.749 0 0 1 0-1.06l3-3a.75.75 0 0 1 1.06 1.06L11.061 12Z"></path></svg>                            </button>
                            <button type="button" class="hidden absolute top-0 end-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-next>
                                <svg  class="stroke-gray-300 fill-white" width="48" height="48" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm2.53 10.53-3 3a.75.75 0 0 1-1.06-1.06L12.939 12 10.47 9.53a.75.75 0 0 1 1.06-1.06l3 3a.749.749 0 0 1 0 1.06Z"></path></svg>                            </button>
                        </div>
    </div>

    <div class="w-full max-w-7xl mx-auto py-2 md:px-4 px-1 flex flex-row md:mt-6 mt-4 md:h-auto h-14">
        <div class="lg:block md:block hidden relative mx-auto w-1/6">
            <button id="dropdownBtn" class="h-[6vh] w-full bg-blue-900 text-white rounded-md p-2 flex justify-center items-center">
                <img id="selectedImage" src="{{ asset('images/destinationhome.svg') }}" class="w-8 h-auto mr-2">
                <span id="selectedText" class="text-custom-yellow">Destinasi</span>
                <svg id="arrowIcon" class="fill-custom-yellow ml-4 w-4 h-4 transform transition-transform" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>  
            </button>
        
            <div id="dropdownContent" class="absolute left-0 mt-1 w-full bg-white border border-gray-300 rounded-md shadow-lg hidden">
                <button class="w-full flex items-center p-2 hover:bg-gray-200" onclick="selectOption('destination', '{{ asset('images/destinationhome.svg') }}', 'Destinasi')">
                    <img src="{{ asset('images/destinationhome.svg') }}" class="w-8 h-auto mr-2">
                    <span class="text-gray-900">Destinasi</span>
                </button>
                <button class="w-full flex items-center p-2 hover:bg-gray-200" onclick="selectOption('rental', '{{ asset('images/carhome.svg') }}', 'Rental')">
                    <img src="{{ asset('images/carhome.svg') }}" class="w-8 h-auto mr-2">
                    <span class="text-gray-900">Rental</span>
                </button>
            </div>
        </div>
        <div class="lg:block md:block hidden w-3/4 rentalcar mx-auto md:px-2 px-0">
            <x-dialog z-index="z-30" blur="md" align="center"/>
            <section class="w-full flex flex-col items-center justify-center">
                <div class="md:block w-full md:max-w-5xl mx-auto max-w-5xl md:h-[6vh] h-[4vh]"> 
                    <div class="border-gray-200">
                        <x-car-rental :date="$date" :person="$person"/>
                    </div>
                </div>
            </section>
            @if($request->has('search')) 
            @if($cars != null)
            <div class="w-full md:max-w-5xl max-w-xs mx-auto md:pt-3 pt-14 md:mt-6 mt-12 px-2">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    @foreach($cars as $car)
                        <livewire:car-item :car="$car" :date="$date"/>
                    @endforeach
                </div>
            </div>
            @endif
            @endif
        </div>
        <div class="destination  md:w-3/4 w-full mx-auto md:px-2 px-1">
            <div class="top-1/2 flex">
                <form action="{{ route('tour-packages.filtering') }}" method="GET" id="search-form" class="flex space-x-4 items-center rounded-md transform transition duration-500 m-auto w-full">
                    <div class="flex w-full rounded-md md:h-[6vh] h-[6vh] relative md:w-full">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-4 h-4 opacity-50 fill-current" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M12 2a7.181 7.181 0 0 1 7 7.333v.05c0 1.35-.37 2.675-1.069 3.83l-.731 1.02-5.2 7.238-5.2-7.233-.731-1.024A7.382 7.382 0 0 1 5 9.387v-.054A7.181 7.181 0 0 1 12 2zm0-2a9.171 9.171 0 0 0-9 9.333v.053a9.4 9.4 0 0 0 1.4 4.934l.773 1.08 5.8 8.067a1.259 1.259 0 0 0 2.057 0l5.8-8.067.77-1.08A9.4 9.4 0 0 0 21 9.387v-.054A9.171 9.171 0 0 0 12 0z"></path>
                                <path d="M12 14a5 5 0 1 1 0-10 5 5 0 0 1 0 10zm0-8a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"></path>
                            </svg>
                        </div>
                        <input type="text" id="name" name="name" autocomplete="off" class="bg-gray-50 border border-gray-300 text-gray-900 md:text-sm text-xs rounded-md focus:ring-transparent block w-full pl-10 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-transparent dark:focus:border-transparent" placeholder="Cari destinasi..." value="{{ request('name') }}" >
                    </div>
                        <button type="submit" class="bg-custom-yellow md:h-[6vh] h-[6vh] py-2 px-5 text-white font-semibold rounded-md lg:text-md md:text-sm text-xs hover:shadow-md transition duration-3000 cursor-pointer hover:scale-100">
                            <span>Cari</span>
                        </button>
                </form>    
                    <div id="name-suggestions" class="absolute cursor-pointer bg-orange-300 rounded-lg px-4 py-2 top-auto left-[28%] transform md:translate-x-1/2 -translate-x-1/4 md:translate-y-6 translate-y-7 line-clamp-1 shadow-sm md:w-auto w-[22rem] md:text-sm text-xs" style="display: none;, z-index: 1000; "></div>
            </div>
        </div>
    </div>
    <section class="w-full max-w-7xl mx-auto md:px-4 px-1 items-center flex mt-4 mb-6">
        <div class="w-full grid grid-cols-4 gap-1 sm:gap-2 md:gap-6 lg:gap-6 items-stretch">
            <div class="cursor-pointer h-fit col-span-1 flex flex-col text-center hover:shadow-soft">
                <a class="h-fit rounded-md" href="{{ route('tour-packages.index') }}">
                    <div class="hover:bg-orange-300 h-fit flex flex-col lg:flex-row justify-between lg:justify-center lg:items-center lg:space-x-4">
                        <img class="mx-auto lg:mx-0 md:h-14 h-10 md:w-14 w-10 aspect-w-1 object-center object-contain rounded-xl" src="{{ asset('images/package-tour.svg') }}" alt="Paket Tour">
                        <h3 class="h-fit text-center lg:text-left my-auto lg:my-0 text-xs lg:text-sm font-normal text-black text-ellipsis overflow-hidden sm:text-sm md:mt-4 md:text-lg">Paket Tour</h3>
                    </div>
                </a>
            </div>
            <div class="cursor-pointer h-fit col-span-1 flex flex-col text-center hover:shadow-soft">
                    <a class="h-fit rounded-md" href="{{ route('blog.index') }}">
                        <div class="hover:bg-orange-300 h-fit flex flex-col lg:flex-row justify-between lg:justify-center lg:items-center lg:space-x-4">
                            <img class="mx-auto lg:mx-0 md:h-14 h-10 md:w-14 w-10 aspect-w-1 object-center object-contain" src="{{ asset('images/promo-page.svg') }}"  alt="Promo">
                            <h3 class="h-fit text-center lg:text-left my-auto lg:my-0 text-xs lg:text-sm font-normal text-black text-ellipsis overflow-hidden sm:text-sm md:mt-4 md:text-lg">Promo Destinasi</h3>
                        </div>
                    </a>
            </div>
                <div class="cursor-pointer h-fit col-span-1 flex flex-col text-center hover:shadow-soft">
                    <a class="h-fit rounded-md" href="{{ route('car.index') }}">
                        <div class="hover:bg-orange-300 h-fit flex flex-col lg:flex-row justify-between lg:justify-center lg:items-center lg:space-x-4">
                            <img class="mx-auto lg:mx-0 md:h-14 h-10 md:w-14 w-10 aspect-w-1 object-center object-contain rounded-xl" src="{{ asset('images/bus-rental.svg') }}" alt="Mobil &amp; Bus Pariwisata">
                            <h3 class="h-fit text-center lg:text-left my-auto lg:my-0 text-xs lg:text-sm font-normal text-black text-ellipsis overflow-hidden sm:text-sm md:mt-4 md:text-lg">Bus Pariwisata</h3>
                        </div>
                    </a>
                </div>
                <div class="h-fit col-span-1 flex flex-col text-center hover:shadow-soft">
                    <a class="h-fit rounded-md" href="{{ route('tour-booking') }}">
                        <div class="hover:bg-orange-300 h-fit flex flex-col lg:flex-row justify-between lg:justify-center lg:items-center lg:space-x-4">
                            <img class="mx-auto lg:mx-0 md:h-14 h-10 md:w-14 w-10 aspect-w-1 object-center object-contain rounded-xl" src="{{ asset('images/custom-tour.svg') }}" alt="Custom Tour">
                            <h3 class="h-fit text-center lg:text-left my-auto lg:my-0 text-xs lg:text-sm font-normal text-black text-ellipsis overflow-hidden sm:text-sm md:mt-4 md:text-lg">Custom Tour</h3>
                        </div>
                    </a>
                </div>
        </div>
    </section>


    <div class="w-full max-w-7xl mx-auto py-2 md:px-4 px-1 md:mt-4 mt-[6%]">
        <div class="flex flex-col w-full mx-auto pb-2">
            <div class="flex flex-row md:justify-between md:m-0 md:pb-2 px-2">
                <div class="flex flex-col space-x-2 md:w-auto w-full">
                    <div class="flex flex-row items-center">
                        <img class="md:w-12 w-10 md:h-12 h-10 object-cover rounded-t-md" src="{{ asset('images/world.png') }}" loading="lazy" alt="" >
                        <div class="md:text-2xl text-sm font-bold pb-1 md:ml-1 ml-2 md:pl-2 pl-0">
                            Destinasi Terbaru
                        </div>
                    </div>
                    <div class="md:block hidden text-base text-gray-400 md:ml-1 ml-2">Temukan Destinasi Terbaru Bersama Kami!
                    </div>
                </div>
                <div class="md:hidden w-full flex flex-row justify-end items-center">
                    <a href="{{ route('tour-packages.index') }}"
                        class="bg-yellow-200 bg-opacity-25 border text-custom-yellow font-bold rounded-lg text-xs px-3 text-center py-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:border-gray-600 dark:focus:ring-gray-700">
                        Lihat semua
                    </a>
                </div>
                <div class="see-more-container my-auto">
                    <a href="{{ route('tour-packages.index') }}"
                        class="inline-flex text-gray-900 bg-yellow-200 bg-opacity-25 focus:outline-none hover:bg-black-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm px-6 py-2 mr-2 mb-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700 items-center transform transition-transform hover:scale-105">
                        <span class="transition-transform transform hover:-translate-x-1 text-custom-yellow font-bold">
                            Lihat Selengkapnya
                        </span>
                    </a>
                </div>
            </div>
            <div class="scrollable-tabs-container rounded-md overflow-hidden relative mx-2 my-2">
                    <div class="grid grid-cols-4 gap-4 py-2 px-1">
                    @foreach ($packages as $package)
                    <div class="md:block hidden hover:-translate-y-2 ease-in duration-150 shadow-md bg-white rounded-md mb-2 card-tour relative">
                        <a href="{{ route('tour-packages.show', $package) }}" class="w-full">
                        <img class="lg:h-[24vh] md:h-[20vh] min-h-[18vh] w-full object-cover rounded-t-md" src="{{ asset($package->cover_image) }}" loading="lazy" alt="" >
                        </a>
                        <div class="md:p-4 p-3">
                            <h4 class="text-black lg:text-md md:text-sm text-sm font-bold uppercase mb-1 line-clamp-1">{{ $package->name }}</h4>
                            <div class="category flex flex-row lg:mb-4 md:mb-4 mb-2">
                                <div class="flex flex-row">
                                    <svg class="my-auto mr-1 text-yellow-600 lg:w-[12px] md:w-[10px] w-[10px]" viewBox="0 0 24 24">
                                    <path d="M12 2a7.181 7.181 0 0 1 7 7.333v.05c0 1.35-.37 2.675-1.069 3.83l-.731 1.02-5.2 7.238-5.2-7.233-.731-1.024A7.382 7.382 0 0 1 5 9.387v-.054A7.181 7.181 0 0 1 12 2zm0-2a9.171 9.171 0 0 0-9 9.333v.053a9.4 9.4 0 0 0 1.4 4.934l.773 1.08 5.8 8.067a1.259 1.259 0 0 0 2.057 0l5.8-8.067.77-1.08A9.4 9.4 0 0 0 21 9.387v-.054A9.171 9.171 0 0 0 12 0z"></path>
                                    <path d="M12 14a5 5 0 1 1 0-10 5 5 0 0 1 0 10zm0-8a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"></path>
                                    </svg>
                                    <p class="destinasi lg:text-md text-xs mb-0">{{ $package->location_package }}</p>
                                </div>
                                    <div class="ml-5 flex flex-row lg:mx-2 md:mx-2">
                                    <svg class="my-auto mr-1 lg:w-[12px] md:w-[10px] w-[10px] text-custom-yellow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g id="_01_align_center" data-name="01 align center"><path d="M21,2H18V0H16V2H8V0H6V2H3A3,3,0,0,0,0,5V24H24V5A3,3,0,0,0,21,2ZM2,5A1,1,0,0,1,3,4H21a1,1,0,0,1,1,1V8H2ZM2,22V10H22V22Z"/><rect x="15" y="13" width="2" height="2"/><rect x="11" y="13" width="2" height="2"/><rect x="7" y="13" width="2" height="2"/><rect x="15" y="17" width="2" height="2"/><rect x="11" y="17" width="2" height="2"/><rect x="7" y="17" width="2" height="2"/></g></svg>
                                    <p class="agenda lg:text-md text-xs">{{ $package->day }} Hari</p>
                                    </div>
                            </div>
                            <div class="lg:mt-0 md:mt-0 mt-4">
                                <div class="flex lg:flex-col flex-col text-[1em] leading-tight">
                                <div class="flex flex-row justify-between"> 
                                    <div class="my-auto">
                                        <p class="lg:mb-1 md:mb-1 mb-0 text-primary md:text-sm text-sm leading-none font-bold">Rp{{ number_format($package->total_harga, '0', ',', '.') }}</p>
                                        @if($package->diskon != 0)
                                        <span class="md:text-xs text-[10px] text-gray-500 leading-tight text-right"><strike>Rp{{ number_format($package->price, '0', ',', '.') }}</strike></span>
                                        @endif
                                        @if($package->diskon != 0)
                                        <span class="md:text-sm text-xs text-custom-yellow rounded-md p-1 leading-none font-bold text-right">{{ number_format($package->diskon, '0', ',', '.') }}%</span>
                                        @endif     
                                    </div>
                                    <div class="">
                                        <a href="{{ route('tour-packages.show', $package) }}"> <button class="bg-custom-yellow lg:px-5 md:px-5 px-3 py-2 border border-1 rounded-full w-full hover:bg-yellow-500 text-white font-semibold transition-colors duration-200 md:text-xs text-[12px]">Lihat Tour</button></a>
                                    </div>
                                </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    </div>
                    <ul class="md:hidden block flex gap-2 mx-0 list-none overflow-x-scroll scrollbar-none scroll-smooth">
                        @foreach ($packages as $package)
                        <div class="hover:-translate-y-2 ease-in duration-150 shadow-md bg-white rounded-md mb-2 card-tour relative">
                            <a href="{{ route('tour-packages.show', $package) }}" class="w-full">
                            <img class="lg:h-[24vh] md:h-[20vh] h-[18vh] w-full object-cover rounded-t-md" src="{{ asset($package->cover_image) }}" loading="lazy" alt="" >
                            </a>
                            <div class="md:p-4 p-3 w-[60vw]">
                                <h4 class="text-black lg:text-md md:text-sm text-sm font-bold uppercase mb-1 line-clamp-1">{{ $package->name }}</h4>
                                <div class="category flex flex-row lg:mb-4 md:mb-4 mb-2">
                                    <div class="flex flex-row">
                                        <svg class="my-auto mr-1 text-yellow-600 lg:w-[12px] md:w-[10px] w-[10px]" viewBox="0 0 24 24">
                                        <path d="M12 2a7.181 7.181 0 0 1 7 7.333v.05c0 1.35-.37 2.675-1.069 3.83l-.731 1.02-5.2 7.238-5.2-7.233-.731-1.024A7.382 7.382 0 0 1 5 9.387v-.054A7.181 7.181 0 0 1 12 2zm0-2a9.171 9.171 0 0 0-9 9.333v.053a9.4 9.4 0 0 0 1.4 4.934l.773 1.08 5.8 8.067a1.259 1.259 0 0 0 2.057 0l5.8-8.067.77-1.08A9.4 9.4 0 0 0 21 9.387v-.054A9.171 9.171 0 0 0 12 0z"></path>
                                        <path d="M12 14a5 5 0 1 1 0-10 5 5 0 0 1 0 10zm0-8a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"></path>
                                        </svg>
                                        <p class="destinasi lg:text-md text-xs mb-0">{{ $package->location_package }}</p>
                                    </div>
                                        <div class="ml-5 flex flex-row lg:mx-2 md:mx-2">
                                        <svg class="my-auto mr-1 lg:w-[12px] md:w-[10px] w-[10px] text-custom-yellow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g id="_01_align_center" data-name="01 align center"><path d="M21,2H18V0H16V2H8V0H6V2H3A3,3,0,0,0,0,5V24H24V5A3,3,0,0,0,21,2ZM2,5A1,1,0,0,1,3,4H21a1,1,0,0,1,1,1V8H2ZM2,22V10H22V22Z"/><rect x="15" y="13" width="2" height="2"/><rect x="11" y="13" width="2" height="2"/><rect x="7" y="13" width="2" height="2"/><rect x="15" y="17" width="2" height="2"/><rect x="11" y="17" width="2" height="2"/><rect x="7" y="17" width="2" height="2"/></g></svg>
                                        <p class="agenda lg:text-md text-xs">{{ $package->day }} Hari</p>
                                        </div>
                                </div>
                                <div class="lg:mt-0 md:mt-0 mt-4">
                                    <div class="flex lg:flex-col flex-col text-[1em] leading-tight">
                                    <div class="flex flex-row justify-between"> 
                                        <div class="my-auto">
                                            <p class="lg:mb-1 md:mb-1 mb-0 text-primary md:text-sm text-sm leading-none font-bold">Rp{{ number_format($package->total_harga, '0', ',', '.') }}</p>
                                            @if($package->diskon != 0)
                                            <span class="md:text-xs text-[10px] text-gray-500 leading-tight text-right"><strike>Rp{{ number_format($package->price, '0', ',', '.') }}</strike></span>
                                            @endif
                                            @if($package->diskon != 0)
                                            <span class="md:text-sm text-xs text-custom-yellow rounded-md p-1 leading-none font-bold text-right">{{ number_format($package->diskon, '0', ',', '.') }}%</span>
                                            @endif     
                                        </div>
                                        <div class="">
                                            <a href="{{ route('tour-packages.show', $package) }}"> <button class="bg-custom-yellow lg:px-5 md:px-5 px-3 py-2 border border-1 rounded-full w-full hover:bg-yellow-500 text-white font-semibold transition-colors duration-200 md:text-xs text-[12px]">Lihat Tour</button></a>
                                        </div>
                                    </div> 
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </ul>
            </div>
        </div>
    </div>
    <div class="w-full max-w-7xl mx-auto py-2 md:px-4 px-1 md:mt-4 mt-[2%] animate">
        <div class="flex flex-col w-full mx-auto pb-2 animate">
            <div class="flex flex-row md:justify-between md:m-0 md:pb-2 px-2">
                <div class="flex flex-col space-x-2 md:w-auto w-full">
                    <div class="flex flex-row items-center">
                        <img class="md:w-12 w-10 md:h-12 h-10 object-cover rounded-t-md" src="{{ asset('images/coupon.png') }}" loading="lazy" alt="" >
                        <div class="md:text-2xl text-sm font-bold pb-1 md:ml-1 ml-2 md:pl-2 pl-0">
                            Diskon Tour
                        </div>
                    </div>
                    <div class="md:block hidden text-base text-gray-400 md:ml-1 ml-2">Hemat Besar untuk Petualangan Tak Terlupakan!
                    </div>
                </div>
                <div class="md:hidden w-full flex flex-row justify-end items-center">
                    <a href="{{ route('tour-packages.index', ['price_filter' => 2]) }}"
                        class="bg-yellow-200 bg-opacity-25 border text-custom-yellow font-bold rounded-lg text-xs px-3 text-center py-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:border-gray-600 dark:focus:ring-gray-700">
                        Lihat semua
                    </a>
                </div>
                <div class="see-more-container my-auto">
                    <a href="{{ route('tour-packages.index', ['price_filter' => 2]) }}"
                        class="inline-flex text-gray-900 bg-yellow-200 bg-opacity-25 focus:outline-none hover:bg-black-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm px-6 py-2 mr-2 mb-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700 items-center transform transition-transform hover:scale-105">
                        <span class="transition-transform transform hover:-translate-x-1 text-custom-yellow font-bold">
                            Lihat Selengkapnya
                        </span>
                    </a>
                </div>
            </div>
            <div class="scrollable-tabs-container rounded-md overflow-hidden relative mx-2 my-2">
                <div class="grid grid-cols-4 gap-4 py-2 px-1">
                @foreach ($valuediskon as $package)
                            <div class="md:block hidden hover:-translate-y-2 ease-in duration-150 shadow-md bg-white rounded-md mb-2 card-tour relative">
                                <a href="{{ route('tour-packages.show', $package) }}" class="w-full">
                                <img class="lg:h-[24vh] md:h-[20vh] min-h-[18vh] w-full object-cover rounded-t-md" src="{{ asset($package->cover_image) }}" loading="lazy" alt="" >
                                </a>
                                <div class="md:p-4 p-3">
                                    <h4 class="text-black lg:text-md md:text-sm text-sm font-bold uppercase mb-1 line-clamp-1">{{ $package->name }}</h4>
                                    <div class="category flex flex-row lg:mb-4 md:mb-4 mb-2">
                                    <div class="flex flex-row">
                                        <svg class="my-auto mr-1 text-yellow-600 lg:w-[12px] md:w-[10px] w-[10px]" viewBox="0 0 24 24">
                                        <path d="M12 2a7.181 7.181 0 0 1 7 7.333v.05c0 1.35-.37 2.675-1.069 3.83l-.731 1.02-5.2 7.238-5.2-7.233-.731-1.024A7.382 7.382 0 0 1 5 9.387v-.054A7.181 7.181 0 0 1 12 2zm0-2a9.171 9.171 0 0 0-9 9.333v.053a9.4 9.4 0 0 0 1.4 4.934l.773 1.08 5.8 8.067a1.259 1.259 0 0 0 2.057 0l5.8-8.067.77-1.08A9.4 9.4 0 0 0 21 9.387v-.054A9.171 9.171 0 0 0 12 0z"></path>
                                        <path d="M12 14a5 5 0 1 1 0-10 5 5 0 0 1 0 10zm0-8a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"></path>
                                        </svg>
                                        <p class="destinasi lg:text-md text-xs mb-0">{{ $package->location_package }}</p>
                                    </div>
                                        <div class="ml-5 flex flex-row lg:mx-2 md:mx-2">
                                        <svg class="my-auto mr-1 lg:w-[12px] md:w-[10px] w-[10px] text-custom-yellow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g id="_01_align_center" data-name="01 align center"><path d="M21,2H18V0H16V2H8V0H6V2H3A3,3,0,0,0,0,5V24H24V5A3,3,0,0,0,21,2ZM2,5A1,1,0,0,1,3,4H21a1,1,0,0,1,1,1V8H2ZM2,22V10H22V22Z"/><rect x="15" y="13" width="2" height="2"/><rect x="11" y="13" width="2" height="2"/><rect x="7" y="13" width="2" height="2"/><rect x="15" y="17" width="2" height="2"/><rect x="11" y="17" width="2" height="2"/><rect x="7" y="17" width="2" height="2"/></g></svg>
                                        <p class="agenda lg:text-md text-xs">{{ $package->day }} Hari</p>
                                        </div>
                                    </div>
                                    <div class="lg:mt-0 md:mt-0 mt-4">
                                        <div class="flex lg:flex-col flex-col text-[1em] leading-tight">
                                        <div class="flex flex-row justify-between"> 
                                            <div class="my-auto">
                                                <p class="lg:mb-1 md:mb-1 mb-0 text-primary md:text-sm text-sm leading-none font-bold">Rp{{ number_format($package->total_harga, '0', ',', '.') }}</p>
                                                @if($package->diskon != 0)
                                                <span class="md:text-xs text-[10px] text-gray-500 leading-tight text-right"><strike>Rp{{ number_format($package->price, '0', ',', '.') }}</strike></span>
                                                @endif
                                                @if($package->diskon != 0)
                                                <span class="md:text-sm text-xs text-custom-yellow rounded-md p-1 leading-none font-bold text-right">{{ number_format($package->diskon, '0', ',', '.') }}%</span>
                                                @endif
                                            </div>
                                            <div class="">
                                                <a href="{{ route('tour-packages.show', $package) }}"> <button class="bg-custom-yellow lg:px-5 md:px-5 px-3 py-2 border border-1 rounded-full w-full hover:bg-yellow-500 text-white font-semibold transition-colors duration-200 md:text-xs text-[10px]">Lihat Tour</button></a>
                                            </div>
                                        </div> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                @endforeach
                </div>
                <ul class="md:hidden block flex gap-2 mx-0 list-none overflow-x-scroll scrollbar-none scroll-smooth">
                            @foreach ($valuediskon as $package)
                            <div class="hover:-translate-y-2 ease-in duration-150 shadow-md bg-white rounded-md mb-2 card-tour relative">
                                <a href="{{ route('tour-packages.show', $package) }}" class="w-full">
                                <img class="lg:h-[24vh] md:h-[20vh] h-[18vh] w-full object-cover rounded-t-md" src="{{ asset($package->cover_image) }}" loading="lazy" alt="" >
                                </a>
                                <div class="md:p-4 p-3 w-[60vw]">
                                    <h4 class="text-black lg:text-md md:text-sm text-sm font-bold uppercase mb-1 line-clamp-1">{{ $package->name }}</h4>
                                    <div class="category flex flex-row lg:mb-4 md:mb-4 mb-2">
                                    <div class="flex flex-row">
                                        <svg class="my-auto mr-1 text-yellow-600 lg:w-[12px] md:w-[10px] w-[10px]" viewBox="0 0 24 24">
                                        <path d="M12 2a7.181 7.181 0 0 1 7 7.333v.05c0 1.35-.37 2.675-1.069 3.83l-.731 1.02-5.2 7.238-5.2-7.233-.731-1.024A7.382 7.382 0 0 1 5 9.387v-.054A7.181 7.181 0 0 1 12 2zm0-2a9.171 9.171 0 0 0-9 9.333v.053a9.4 9.4 0 0 0 1.4 4.934l.773 1.08 5.8 8.067a1.259 1.259 0 0 0 2.057 0l5.8-8.067.77-1.08A9.4 9.4 0 0 0 21 9.387v-.054A9.171 9.171 0 0 0 12 0z"></path>
                                        <path d="M12 14a5 5 0 1 1 0-10 5 5 0 0 1 0 10zm0-8a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"></path>
                                        </svg>
                                        <p class="destinasi lg:text-md text-xs mb-0">{{ $package->location_package }}</p>
                                    </div>
                                        <div class="ml-5 flex flex-row lg:mx-2 md:mx-2">
                                        <svg class="my-auto mr-1 lg:w-[12px] md:w-[10px] w-[10px] text-custom-yellow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g id="_01_align_center" data-name="01 align center"><path d="M21,2H18V0H16V2H8V0H6V2H3A3,3,0,0,0,0,5V24H24V5A3,3,0,0,0,21,2ZM2,5A1,1,0,0,1,3,4H21a1,1,0,0,1,1,1V8H2ZM2,22V10H22V22Z"/><rect x="15" y="13" width="2" height="2"/><rect x="11" y="13" width="2" height="2"/><rect x="7" y="13" width="2" height="2"/><rect x="15" y="17" width="2" height="2"/><rect x="11" y="17" width="2" height="2"/><rect x="7" y="17" width="2" height="2"/></g></svg>
                                        <p class="agenda lg:text-md text-xs">{{ $package->day }} Hari</p>
                                        </div>
                                    </div>
                                    <div class="lg:mt-0 md:mt-0 mt-4">
                                        <div class="flex lg:flex-col flex-col text-[1em] leading-tight">
                                        <div class="flex flex-row justify-between"> 
                                            <div class="my-auto">
                                                <p class="lg:mb-1 md:mb-1 mb-0 text-primary md:text-sm text-sm leading-none font-bold">Rp{{ number_format($package->total_harga, '0', ',', '.') }}</p>
                                                @if($package->diskon != 0)
                                                <span class="md:text-xs text-[10px] text-gray-500 leading-tight text-right"><strike>Rp{{ number_format($package->price, '0', ',', '.') }}</strike></span>
                                                @endif
                                                @if($package->diskon != 0)
                                                <span class="md:text-sm text-xs text-custom-yellow rounded-md p-1 leading-none font-bold text-right">{{ number_format($package->diskon, '0', ',', '.') }}%</span>
                                                @endif
                                            </div>
                                            <div class="">
                                                <a href="{{ route('tour-packages.show', $package) }}"> <button class="bg-custom-yellow lg:px-5 md:px-5 px-3 py-2 border border-1 rounded-full w-full hover:bg-yellow-500 text-white font-semibold transition-colors duration-200 md:text-xs text-[10px]">Lihat Tour</button></a>
                                            </div>
                                        </div> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                </ul>
            </div>
        </div>
    </div>
    <div id="default-carousel" class="relative w-full md:hidden" data-carousel="slide">
        <!-- Carousel wrapper -->
        <div class="relative h-56 overflow-hidden rounded-lg md:h-96">
            <!-- Slide 1 -->
            <div class="hidden duration-700 ease-in-out" data-carousel-item>
                <div class="py-2 px-2 animate">
                    <img class="w-[32vw] h-[20vh] m-auto" src="{{ asset('images/team.svg') }}" loading="lazy" alt="Hassle-Free" />
                    <h3 class="font-bold text-1x1 pb-2 text-center">Agensi Berkompeten</h3>
                    <p class="text-sm leading-tight px-4 text-center">Kami menyesuaikan keinginan liburan Anda agar optimal</p>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="hidden duration-700 ease-in-out" data-carousel-item>
                <div class="py-2 px-2 animate">
                    <img class="w-[32vw] h-[20vh] m-auto" src="{{ asset('images/family.svg') }}" loading="lazy" alt="Get packages" />
                    <h3 class="font-bold text-1x1 pb-2 text-center">Wisata Ramah Keluarga</h3>
                    <p class="text-sm leading-tight text-center">Aman bagi para customer yang membawa keluarga</p>
                </div>
            </div>
            <!-- Slide 3 -->
            <div class="hidden duration-700 ease-in-out" data-carousel-item>
                <div class="py-2 px-2 animate">
                    <img class="w-[32vw] h-[20vh] m-auto" src="{{ asset('images/custom.svg') }}" loading="lazy" alt="Expertise" />
                    <h3 class="font-bold text-1x1 pb-2 text-center">Reservasi Paket Custom</h3>
                    <p class="text-sm leading-tight text-center">Sesuaikan rute perjalanan melalui Paket Wisata Khusus</p>
                </div>
            </div>
        </div>
    
        <!-- Carousel indicators -->
        <div class="absolute z-30 flex -translate-x-1/2 bottom-5 left-1/2 space-x-3">
            <button type="button" class="w-3 h-3 bg-orange-300 rounded-full" aria-current="true" aria-label="Slide 1" data-carousel-slide-to="0"></button>
            <button type="button" class="w-3 h-3 rounded-full" aria-current="false" aria-label="Slide 2" data-carousel-slide-to="1"></button>
            <button type="button" class="w-3 h-3 rounded-full" aria-current="false" aria-label="Slide 3" data-carousel-slide-to="2"></button>
        </div>
    </div>
    
    <div class="kelebihan w-full mx-auto md:mt-4 mt-4 px-1 pt-4 items-center text-center md:block hidden">
        <div class="grid grid-cols-1 md:grid-cols-3 space-y-4 md:space-y-0 md:gap-2 py-2 max-w-7xl mx-auto">
            <div class="py-2 px-2 animate">
                <img class="md:w-[16vw] w-[32vw] h-[20vh] aspect-auto m-auto" src="{{ asset('images/team.svg') }}" loading="lazy"
                    alt="Hassle-Free" />
                <h3 class="font-bold md:text-1xl text-1x1 pb-2">Agensi Berkompeten</h3>
                <span class="text-sm leading-tight px-4">Kami menyesuaikan keinginan liburan Anda agar optimal</span>
            </div>
            <div class="py-2 px-2 animate">
                <img class="md:w-[16vw] w-[32vw] h-[20vh] aspect-auto m-auto" src="{{ asset('images/family.svg') }}" loading="lazy"
                    alt="Get packages" />
                <h3 class="font-bold md:text-1xl text-1x1 pb-2">Wisata Ramah Keluarga</h3>
                <span class="text-sm leading-tight">Aman bagi para customer yang membawa keluarga</span>
            </div>
            <div class="py-2 px-2 animate">
                <img class="md:w-[16vw] w-[32vw] h-[20vh] aspect-auto m-auto" src="{{ asset('images/custom.svg') }}" loading="lazy"
                    alt="Expertise" />
                <h3 class="font-bold md:text-1xl text-1x1 pb-2">Reservasi Paket Custom</h3>
                <span class="text-sm leading-tight">Sesuaikan rute perjalanan melalui Paket Wisata Khusus</span>
            </div>
           
        </div>
    </div>
    <div class="w-full mx-auto lg:mt-[60px] md:mt-[60px] mt-[40px] px-2 text-center md:h-[400px] mb-4">
        <div class="grid grid-cols-1 md:grid-cols-2 space-y-52 md:space-y-0 md:gap-2 py-2 max-w-7xl mx-auto animate">
            <div class="py-2 px-2 lingkaran md:[400px]">
                <div class="coba">
                    <input type="radio" name="slider" id="item-1" checked>
                    <input type="radio" name="slider" id="item-2">
                    <input type="radio" name="slider" id="item-3">
                  <div class="cards">
                    <label class="card" for="item-1" id="image-1">
                      <img class="gmbcr md:w-80 w-96" src="{{ asset('images/paketimg.svg') }}">
                    </label>
                    <label class="card" for="item-2" id="image-2">
                      <img class="gmbcr md:w-80 w-96" src="{{ asset('images/tentukanpaket.svg') }}">
                    </label>
                    <label class="card" for="item-3" id="image-3">
                      <img class="gmbcr md:w-80 w-96" src="{{ asset('images/pilihpaket.svg') }}">
                    </label>
                  </div>
                </div>
            </div>
            <div class="pt-6 md:px-8 px-2 md:mt-0 mt-[20%] md:min-h-[400px]">
                <div class="" id="accordion-flush" data-accordion="collapse" data-active-classes="bg-white text-gray-900 dark:text-white" data-inactive-classes="text-gray-500 dark:text-gray-400">
                    <h2 id="accordion-flush-heading-1" class="py-2 px-2">
                    <button type="button" class="flex items-center justify-between w-full py-2 px-2 font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-700 dark:text-gray-400" data-accordion-target="#accordion-flush-body-1" aria-expanded="true" aria-controls="accordion-flush-body-1">
                        <span class="lg:text-lg md:text-base text-sm font-bold">1. Pilih Paket Tour Sesuai Keinginan Anda</span>
                        <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                        </svg>
                    </button>
                    </h2>
                    <div id="accordion-flush-body-1" class="hidden" aria-labelledby="accordion-flush-heading-1">
                    <div class="py-5 px-4 border-b border-gray-200 dark:border-gray-700">
                        <p class="mb-2 text-left text-gray-500 dark:text-gray-400 lg:text-base md:text-sm text-sm">Bisa memilih pada menu paket tour atau pada halaman utama tersedia pencarian berdasarkan nama destinasi, Lalu pilih salah satu paket tour.</p>
                    </div>
                    </div>
                    <h2 id="accordion-flush-heading-2" class="py-2 px-2">
                    <button type="button" class="flex items-center justify-between w-full py-2 px-2 font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-700 dark:text-gray-400" data-accordion-target="#accordion-flush-body-2" aria-expanded="false" aria-controls="accordion-flush-body-2">
                        <span class="lg:text-lg md:text-base text-sm font-bold">2. Tentukan jumlah dan Tanggal Mulai Kegiatan</span>
                        <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                        </svg>
                    </button>
                    </h2>
                    <div id="accordion-flush-body-2" class="hidden" aria-labelledby="accordion-flush-heading-2">
                    <div class="py-5 px-4 border-b border-gray-200 dark:border-gray-700">
                        <p class="mb-2 text-left text-gray-500 dark:text-gray-400 lg:text-base md:text-sm text-sm">Jumlah harga akan muncul ketika sudah menentukan berapa orang, Kemudian tentukan tanggal dan klik tambahkan pesanan.</p>
                    </div>
                    </div>
                    <h2 id="accordion-flush-heading-3" class="py-2 px-2">
                    <button type="button" class="flex items-center justify-between w-full py-2 px-2 font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-700 dark:text-gray-400" data-accordion-target="#accordion-flush-body-3" aria-expanded="false" aria-controls="accordion-flush-body-3">
                        <span class="lg:text-lg md:text-base text-sm font-bold">3. Lakukan Pembayaran</span>
                        <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                        </svg>
                    </button>
                    </h2>
                    <div id="accordion-flush-body-3" class="hidden" aria-labelledby="accordion-flush-heading-3">
                    <div class="py-5 px-4 border-b border-gray-200 dark:border-gray-700">
                        <p class="mb-2 text-left text-gray-500 dark:text-gray-400 lg:text-base md:text-sm text-sm">Jika sudah yakin terkait pilihan paket, silahkan lakukan pembayaran.</p>
                    </div>
                    </div>
                </div>
            </div>
           
        </div>
    </div>
        
    <div class="w-full">
        <div class="flex md:flex-row flex-col w-full max-w-7xl mx-auto py-2 md:px-8 px-2 items-center h-auto">
            <div class="flex md:flex-col flex-row pt-4 md:w-2/5 w-full">
                <div>
                   <h4 class="md:text-1xl text-1x1 font-bold">Ulasan Pengalaman Mereka</h4>
                   <p class="">Overall Rating: {{ $overallAverage }}<span class="text-2xl text-yellow-400 my-auto">★</span></p>
                   {{-- <p class="text-white">
                       {{$total}} Ulasan
                   </p> --}}
               </div>
               <div class="md:pt-0 pt-4">
                    @include('testimonial')
                </div>

            </div>
            <div id="default-carousel" class="relative w-full" data-carousel="slide">
                <div class="relative md:h-60 h-56 overflow-hidden rounded-lg flex flex-row duration-2000 ease-in-out">
                    @foreach ($testimonials as $key => $testimonial)
                        <div class="hidden duration-700 ease-in-out" data-carousel-item>
                            <div class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2">
                                <div class="w-full bg-blue-900 h-40 border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 p-5">
                                    <div class="rated">
                                        @for($i=1;$i<=$testimonial->star_rating; $i++)
                                            <span class="star-rating-complete text-yellow-400" title="text">★</span>
                                        @endfor
                                    </div>
                                    <p class="mb-3 font-normal leading-relaxed text-white dark:text-gray-400">{{ $testimonial->description_testimonial }}</p>
                                    <p class="mt-4 text-sm font-medium text-gray-200">
                                        &mdash; {{ $testimonial->customer ? $testimonial->customer->name : 'Anonymous' }}
                                    </p>                                
                                </div>
                            </div>
                        </div>
                    @endforeach
                    
                </div>
            </div>
            
        </div>
        
    </div>
    <div class="w-full max-w-7xl mx-auto py-2 md:px-4 px-1 animate">
        <div class="flex flex-row md:justify-between md:m-0 mx-auto md:pb-2 px-2">
            <div class="flex flex-col md:w-auto w-full">
                <div class="items-center">
                    <div class="md:text-2xl text-sm text-left font-bold pb-1">Raih Destinasi</div>
                </div>
                <div class="md:text-base text-xs text-gray-400">Pilih kota yang akan kamu eksplorasi
                </div>
            </div>
            <div class="md:hidden w-full flex flex-row justify-end items-center">
                <a href="{{ route('tour-packages.index') }}"
                    class="bg-yellow-200 bg-opacity-25 border text-custom-yellow font-bold rounded-lg text-xs px-3 text-center py-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:border-gray-600 dark:focus:ring-gray-700">
                    Lihat semua
                </a>
            </div>
            <div class="see-more-container my-auto">
                <a href="{{ route('tour-packages.index') }}"
                    class="inline-flex text-gray-900 bg-yellow-200 bg-opacity-25 focus:outline-none hover:bg-black-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm px-6 py-2 mr-2 mb-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700 items-center transform transition-transform hover:scale-105">
                    <span class="transition-transform transform hover:-translate-x-1 text-custom-yellow font-bold">
                        Lihat Semua
                    </span>
                </a>
            </div>
        </div>
        <div class="scrollable-tabs-container rounded-md overflow-hidden relative mx-2 my-2 drop-shadow-md">
                <div class="left-arrow absolute h-[100%] w-[100px] top-0 hidden items-center px-8 pointer-events-none z-30">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-8 p-2 cursor-pointer text-white rounded-full pointer-events-auto">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                    </svg>
                </div>
        
                <ul class="py-4 flex md:gap-6 gap-4 mx-0 list-none overflow-x-scroll scrollbar-none scroll-smooth">
                
                        @foreach ($displaycity as $location => $packageGroup)
                        @php
                            $firstPackage = $packageGroup->first();
                        @endphp
                        <li>
                        <a href="{{ route('tour-packages.index', ['city_filter' => $firstPackage->location_package]) }}" class="pt-4 flex-shrink-0 md:w-[16vw] w-[36vw] relative block rounded-lg hover:-translate-y-2 ease-in duration-150 hover:shadow-sm">
                            <div class="w-full md:h-[16vh] h-[14vh] bg-cover bg-center relative rounded-lg" style="background-image: url('{{ asset($firstPackage->cover_image) }}');">
                                <div class="absolute inset-0 bg-black opacity-50 rounded-lg"></div>
                                <div class="absolute inset-0 bg-gradient-to-b from-blue-700 opacity-70 rounded-lg"></div>
                            </div>
                            <div class="absolute inset-0 flex items-center justify-center text-white z-10">
                                <h3 class="md:text-1xl text-1x1 font-semibold hover:text-white-700/75 hover:border-b-2 hover:border-custom-yellow">{{ $firstPackage->location_package }}</h3>
                            </div>
                        </a>
                        </li>
                        @endforeach
                </ul>
        
                <div class="right-arrow active absolute h-[100%] w-[100px] top-0 hidden items-center px-8 pointer-events-none z-30">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-8 p-2 fill-none cursor-pointer text-white rounded-full pointer-events-auto">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                </svg>
                </div>
        </div>
        
    </div>

    <div class="w-full max-w-7xl mx-auto py-2 md:px-4 px-1 md:mt-4 mt-[2%] animate">
        <div class="flex flex-col w-full mx-auto pb-2 animate">
            <div class="flex flex-row md:justify-between md:m-0 md:pb-2 px-2">
                <div class="flex flex-col space-x-2 md:w-auto w-full">
                    <div class="flex flex-row items-center">
                        <img class="md:w-12 w-10 md:h-12 h-10 object-cover rounded-t-md" src="{{ asset('images/icon-bushome.svg') }}" loading="lazy" alt="" >
                         <div class="md:text-2xl text-sm font-bold pb-1 md:ml-1 ml-2 md:pl-2 pl-0">
                            Ayo Berwisata
                        </div>
                    </div>
                    <div class="md:block hidden text-base text-gray-400 md:ml-1 ml-2">Dapatkan Harga Terbaik untuk Eksplorasi Menarik</div>
                </div>
                <div class="md:hidden w-full flex flex-row justify-end items-center">
                    <a href="{{ route('car.index') }}"
                    class="bg-yellow-200 bg-opacity-25 border text-custom-yellow font-bold rounded-lg text-xs px-3 text-center py-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:border-gray-600 dark:focus:ring-gray-700">
                        Lihat semua
                    </a>
                </div>
                <div class="see-more-container my-auto">
                        <a href="{{ route('car.index') }}"
                             class="inline-flex text-gray-900 bg-yellow-200 bg-opacity-25 focus:outline-none hover:bg-black-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm px-6 py-2 mr-2 mb-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700 items-center transform transition-transform hover:scale-105">
                            <span class="transition-transform transform hover:-translate-x-1 text-custom-yellow font-bold">
                                Lihat Selengkapnya
                            </span>
                            
                        </a>
                </div>
            </div>
            <div class="scrollable-tabs-container rounded-md overflow-hidden relative mx-2 my-2">
                @if($cars->isNotEmpty())
                <ul class="md:hidden block py-4 flex gap-4 mx-0 list-none overflow-x-scroll scrollbar-none scroll-smooth">
                    @foreach($cars as $car)
                    <div class="hover:-translate-y-2 ease-in duration-150 shadow-md rounded-md mb-2 relative">
                            <div class="w-[60vw] h-full justify-between px-4 py-4 mb-1 shadow items-center flex flex-col border-2 border-gray-200 rounded-md scale-100 hover:scale-105 hover:z-30 bg-white">
                                <div class="w-full">
                                    <img class="lg:h-[24vh] md:h-[20vh] h-[18vh] w-full object-cover" src="{{ $car->image_url }}" alt="{{ $car->name }}"/>
                                </div>
                                <div class="flex flex-col w-full mt-4">
                                    <div class="w-full flex flex-row md:w-5/6 justify-between">
                                        <div class="md:w-3/6 w-3/6">
                                            <div class="">
                                                <p class="font-bold text-md">{{ $car->name }}</p>
                                            </div>
                                        </div>
                                        <div class="items-end md:w-2/6">
                                            <p class="font-bold text-sm">Rp{{ number_format($car->price, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                    <div class="flex justify-start mt-4">
                                        <div class="flex flex-row gap-4">
                                            <div class="flex w-full mt-2 gap-1 items-center">
                                                <svg class="w-4 h-4 my-auto" viewBox="0 0 24 24" fill="#25314C" xmlns="http://www.w3.org/2000/svg"><path d="M16.08 10.389a.75.75 0 0 1 .931-.509 1.156 1.156 0 0 0 .329.04 1.583 1.583 0 0 0 .4-3.114.75.75 0 0 1 .377-1.452 3.083 3.083 0 0 1-.778 6.066 2.645 2.645 0 0 1-.751-.1.75.75 0 0 1-.508-.931Zm2.82 1.542h-.03a.75.75 0 0 0-.027 1.5 2.383 2.383 0 0 1 2.407 2.58V18a.75.75 0 0 0 1.5 0v-1.99a3.822 3.822 0 0 0-3.85-4.079ZM6.67 11.42a2.655 2.655 0 0 0 .751-.1A.75.75 0 1 0 7 9.88a1.156 1.156 0 0 1-.329.04 1.588 1.588 0 0 1-.394-3.12.75.75 0 1 0-.377-1.456 3.087 3.087 0 0 0 .77 6.076Zm-.811 1.23a.74.74 0 0 0-.779-.719 3.823 3.823 0 0 0-3.83 4.079V18a.75.75 0 0 0 1.5 0v-1.99a2.351 2.351 0 0 1 2.391-2.58.749.749 0 0 0 .718-.78ZM8.258 7a3.75 3.75 0 1 1 3.75 3.75A3.754 3.754 0 0 1 8.258 7Zm1.5 0a2.25 2.25 0 1 0 2.25-2.25A2.253 2.253 0 0 0 9.758 7Zm4.019 5.139h-3.554a4.889 4.889 0 0 0-5.2 5.211V20a.75.75 0 0 0 1.5 0v-2.65a3.441 3.441 0 0 1 3.7-3.711h3.554a3.441 3.441 0 0 1 3.7 3.711V20a.75.75 0 0 0 1.5 0v-2.65a4.889 4.889 0 0 0-5.2-5.211Z"></path></svg>                                                <p class="md:text-sm text-xs text-gray-600 ">{{ $car->capacity}}</p>
                                            </div>
                                            <div class="flex w-full mt-2 gap-1">
                                                <svg class="w-4 h-4 my-auto" viewBox="0 0 24 24" fill="#25314C" xmlns="http://www.w3.org/2000/svg"><path d="m20.049 10.433-.088-.683h1.038a.75.75 0 0 0 0-1.5h-1.23l-.111-.863c-.244-1.471-.52-3.137-3.701-3.137H8.04c-3.181 0-3.457 1.667-3.705 3.165l-.107.835h-1.23a.75.75 0 0 0 0 1.5h1.038l-.087.683c-.492.172-.845.435-1.062.681-.502.569-.719 1.36-.611 2.227l.39 3.124c.143 1.144.544 2.578 2.083 3.084V21a.75.75 0 0 0 1.5 0v-1.25h11.5V21a.75.75 0 0 0 1.5 0v-1.451c1.538-.506 1.939-1.94 2.083-3.084l.39-3.124c.108-.867-.108-1.658-.611-2.228-.217-.246-.57-.508-1.062-.681ZM8.041 5.75h7.917c1.909 0 1.988.474 2.217 1.855l.338 2.645H5.486l.334-2.617c.233-1.408.312-1.883 2.221-1.883Zm11.803 10.529c-.187 1.492-.635 1.971-1.844 1.971H6c-1.209 0-1.658-.479-1.844-1.971l-.39-3.124c-.054-.434.033-.806.247-1.048.208-.237.542-.356.992-.356h13.99c.45 0 .784.12.992.356.214.242.301.614.247 1.049l-.39 3.124ZM9.75 3a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 0 1.5h-3A.75.75 0 0 1 9.75 3Zm8.28 11.47a.75.75 0 1 1-1.06 0c.28-.28.78-.28 1.06 0Zm-11 0a.75.75 0 1 1-1.059 1.06.75.75 0 0 1 1.059-1.06Zm8.22.53a.75.75 0 0 1-.75.75h-5a.75.75 0 0 1 0-1.5h5a.75.75 0 0 1 .75.75Z"></path></svg>
                                                <p class="md:text-sm text-xs text-gray-600">{{ $car->transmission}}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                     </div>
                     @endforeach
                </ul>
                    <div class="grid grid-cols-4 gap-4 py-2 px-1">
                        @foreach($cars as $car)
                        <div class="md:block hidden px-6 py-4 mb-1 shadow items-center flex flex-col border-2 border-gray-200 rounded-md scale-100 hover:scale-105 hover:z-30 bg-white">
                            <div class="flex justify-center">
                                <img class="w-56 h-40" src="{{ $car->image_url }}" alt="{{ $car->name }}"/>
                            </div>
                            <div class="flex flex-col w-full mt-4">
                                <div class="w-full flex flex-row justify-between">
                                    <div class="md:w-3/6 w-3/6">
                                        <div class="">
                                            <p class="font-bold text-md">{{ $car->name }}</p>
                                        </div>
                                    </div>
                                    <div class="items-end">
                                        <p class="font-bold text-sm">Rp{{ number_format($car->price, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                <div class="flex justify-start mt-4">
                                    <div class="flex flex-row gap-4">
                                        <div class="flex w-full mt-2 gap-1 items-center">
                                            <svg class="w-4 h-4 my-auto" viewBox="0 0 24 24" fill="#25314C" xmlns="http://www.w3.org/2000/svg"><path d="M16.08 10.389a.75.75 0 0 1 .931-.509 1.156 1.156 0 0 0 .329.04 1.583 1.583 0 0 0 .4-3.114.75.75 0 0 1 .377-1.452 3.083 3.083 0 0 1-.778 6.066 2.645 2.645 0 0 1-.751-.1.75.75 0 0 1-.508-.931Zm2.82 1.542h-.03a.75.75 0 0 0-.027 1.5 2.383 2.383 0 0 1 2.407 2.58V18a.75.75 0 0 0 1.5 0v-1.99a3.822 3.822 0 0 0-3.85-4.079ZM6.67 11.42a2.655 2.655 0 0 0 .751-.1A.75.75 0 1 0 7 9.88a1.156 1.156 0 0 1-.329.04 1.588 1.588 0 0 1-.394-3.12.75.75 0 1 0-.377-1.456 3.087 3.087 0 0 0 .77 6.076Zm-.811 1.23a.74.74 0 0 0-.779-.719 3.823 3.823 0 0 0-3.83 4.079V18a.75.75 0 0 0 1.5 0v-1.99a2.351 2.351 0 0 1 2.391-2.58.749.749 0 0 0 .718-.78ZM8.258 7a3.75 3.75 0 1 1 3.75 3.75A3.754 3.754 0 0 1 8.258 7Zm1.5 0a2.25 2.25 0 1 0 2.25-2.25A2.253 2.253 0 0 0 9.758 7Zm4.019 5.139h-3.554a4.889 4.889 0 0 0-5.2 5.211V20a.75.75 0 0 0 1.5 0v-2.65a3.441 3.441 0 0 1 3.7-3.711h3.554a3.441 3.441 0 0 1 3.7 3.711V20a.75.75 0 0 0 1.5 0v-2.65a4.889 4.889 0 0 0-5.2-5.211Z"></path></svg>
                                            <p class="md:text-sm text-xs text-gray-600 ">{{ $car->capacity}}</p>
                                        </div>
                                        <div class="flex w-full mt-2 gap-1">
                                            <svg class="w-4 h-4 my-auto" viewBox="0 0 24 24" fill="#25314C" xmlns="http://www.w3.org/2000/svg"><path d="m20.049 10.433-.088-.683h1.038a.75.75 0 0 0 0-1.5h-1.23l-.111-.863c-.244-1.471-.52-3.137-3.701-3.137H8.04c-3.181 0-3.457 1.667-3.705 3.165l-.107.835h-1.23a.75.75 0 0 0 0 1.5h1.038l-.087.683c-.492.172-.845.435-1.062.681-.502.569-.719 1.36-.611 2.227l.39 3.124c.143 1.144.544 2.578 2.083 3.084V21a.75.75 0 0 0 1.5 0v-1.25h11.5V21a.75.75 0 0 0 1.5 0v-1.451c1.538-.506 1.939-1.94 2.083-3.084l.39-3.124c.108-.867-.108-1.658-.611-2.228-.217-.246-.57-.508-1.062-.681ZM8.041 5.75h7.917c1.909 0 1.988.474 2.217 1.855l.338 2.645H5.486l.334-2.617c.233-1.408.312-1.883 2.221-1.883Zm11.803 10.529c-.187 1.492-.635 1.971-1.844 1.971H6c-1.209 0-1.658-.479-1.844-1.971l-.39-3.124c-.054-.434.033-.806.247-1.048.208-.237.542-.356.992-.356h13.99c.45 0 .784.12.992.356.214.242.301.614.247 1.049l-.39 3.124ZM9.75 3a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 0 1.5h-3A.75.75 0 0 1 9.75 3Zm8.28 11.47a.75.75 0 1 1-1.06 0c.28-.28.78-.28 1.06 0Zm-11 0a.75.75 0 1 1-1.059 1.06.75.75 0 0 1 1.059-1.06Zm8.22.53a.75.75 0 0 1-.75.75h-5a.75.75 0 0 1 0-1.5h5a.75.75 0 0 1 .75.75Z"></path></svg>
                                            <p class="md:text-sm text-xs text-gray-600">{{ $car->transmission}}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>  
        </div>
    </div>
 

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
         @keyframes typing {
            from {
                width: 0;
            }
            to {
                width: 100%;
            }
        }
        #title::placeholder {
            animation: typing 2s steps(40) 1s 1 normal both;
            overflow: hidden;
            white-space: nowrap;
        }
        @keyframes animateShowOpacity {
            0%{
                opacity: 0;
            }
            100%{
                opacity: 100%;
            }
        }

        .animate{
            opacity: 0;

        }
        .animate.show{
            animation: animateShowOpacity 2.4s forwards;
        }
   
        .scrollable-tabs-container ul {
        -ms-overflow-style: none;
        }
        .scrollable-tabs-container ul.dragging a {
        pointer-events: none;
        }
        .scrollable-tabs-container ul.dragging {
        scroll-behavior: auto;
        }
        .scrollable-tabs-container .right-arrow.active,
        .scrollable-tabs-container .left-arrow.active {
        display: flex;
        }

        .scrollable-tabs-container .right-arrow {
        right: 0;
        justify-content: flex-end;
        }

        .scrollable-tabs-container svg:hover {
        background: #333;
        }
    </style>

    <script>
                const dropdownBtn = document.getElementById('dropdownBtn');
                const dropdownContent = document.getElementById('dropdownContent');
                const rentalCarDiv = document.querySelector('.rentalcar');
                const destinationDiv = document.querySelector('.destination');
                const selectedImage = document.getElementById('selectedImage');
                const selectedText = document.getElementById('selectedText');

                dropdownBtn.addEventListener('click', () => {
                    dropdownContent.classList.toggle('hidden');
                });

                function selectOption(option, imgSrc, text) {
                    selectedImage.src = imgSrc;
                    selectedText.textContent = text;

                    if (option === 'destination') {
                        rentalCarDiv.style.display = 'none';
                        destinationDiv.style.display = 'block';
                    } else if (option === 'rental') {
                        destinationDiv.style.display = 'none';
                        rentalCarDiv.style.display = 'block';
                    }

                    dropdownContent.classList.add('hidden');
                }
                rentalCarDiv.style.display = 'none';
                destinationDiv.style.display = 'block';

                    $('input').on('change', function() {
                        $('.lingkaran');
                    });

                    const titleInput = document.getElementById('name');
            const suggestionsContainer = document.getElementById('name-suggestions');
            document.getElementById('search-form').addEventListener('submit', function(event) {
                var searchInput = document.getElementById('name').value.trim();
                if (!searchInput) {
                    event.preventDefault(); // Prevent form submission
                    alert("Silakan masukkan destinasi yang akan dicari.");
                }
            });
            // Handler utama untuk menampilkan saran berdasarkan input
            titleInput.addEventListener('input', () => {
                const query = titleInput.value.trim();
                if (query !== '') {
                    fetch(`/suggestions?query=${query}`)
                        .then(response => response.json())
                        .then(data => {
                            const suggestions = data.suggestions;

                            // Kosongkan saran sebelumnya
                            suggestionsContainer.innerHTML = '';
                            
                            if (suggestions.length > 0) {
                                // Tampilkan saran baru
                                suggestions.forEach(suggestion => {
                                    const suggestionDiv = document.createElement('div');
                                    suggestionDiv.textContent = suggestion;
                                    suggestionDiv.classList.add('suggestion');
                                    suggestionsContainer.appendChild(suggestionDiv);

                                    // Tambah event click untuk memilih saran
                                    suggestionDiv.addEventListener('click', () => {
                                        titleInput.value = suggestion;
                                        suggestionsContainer.innerHTML = '';
                                        suggestionsContainer.style.display = 'none';
                                    });
                                });
                                suggestionsContainer.style.display = 'block';
                            } else {
                                suggestionsContainer.style.display = 'none';
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching suggestions:', error);
                        });
                } else {
                    // Sembunyikan kontainer jika query kosong
                    suggestionsContainer.innerHTML = '';
                    suggestionsContainer.style.display = 'none';
                }
            });

            // Menambahkan efek hover pada elemen saran
            suggestionsContainer.addEventListener('mouseover', (event) => {
                if (event.target.classList.contains('suggestion')) {
                    event.target.style.backgroundColor = 'lightyellow';
                }
            });
            suggestionsContainer.addEventListener('mouseout', (event) => {
                if (event.target.classList.contains('suggestion')) {
                    event.target.style.backgroundColor = 'transparent';
                }
            });

            // Menyembunyikan saran saat klik di luar input atau saran
            document.addEventListener('click', (event) => {
                if (!titleInput.contains(event.target) && !suggestionsContainer.contains(event.target)) {
                    suggestionsContainer.style.display = 'none';
                }
            });


                
                    function isElementViewport(el){
                        const rect = el.getBoundingClientRect();
                        var bottom = ($(document).scrollTop() + window.screen.height)/2;
                        return(
                            rect.top <= bottom
                        );
                    }

                    function animateBoxesOnScroll(){
                        const boxes = document.querySelectorAll('.animate');
                        boxes.forEach((box) => {
                            if(isElementViewport(box)){
                                box.classList.add('show');
                            }
                        });
                    }


                    $('.animate').ready(()=>{
                        document.addEventListener('scroll', animateBoxesOnScroll);
                    })
                    animateBoxesOnScroll();
                    const tabs = document.querySelectorAll(".scrollable-tabs-container a");
                    const rightArrow = document.querySelector(
                    ".scrollable-tabs-container .right-arrow svg"
                    );
                    const leftArrow = document.querySelector(
                    ".scrollable-tabs-container .left-arrow svg"
                    );
                    const tabsList = document.querySelector(".scrollable-tabs-container ul");
                    const leftArrowContainer = document.querySelector(
                    ".scrollable-tabs-container .left-arrow"
                    );
                    const rightArrowContainer = document.querySelector(
                    ".scrollable-tabs-container .right-arrow"
                    );

                    const removeAllActiveClasses = () => {
                    tabs.forEach((tab) => {
                        tab.classList.remove("active");
                    });
                    };

                    tabs.forEach((tab) => {
                    tab.addEventListener("click", () => {
                        removeAllActiveClasses();
                        tab.classList.add("active");
                    });
                    });

                    const manageIcons = () => {
                    if (tabsList.scrollLeft >= 20) {
                        leftArrowContainer.classList.add("active");
                    } else {
                        leftArrowContainer.classList.remove("active");
                    }

                    let maxScrollValue = tabsList.scrollWidth - tabsList.clientWidth - 20;
                    console.log("scroll width: ", tabsList.scrollWidth);
                    console.log("client width: ", tabsList.clientWidth);

                    if (tabsList.scrollLeft >= maxScrollValue) {
                        rightArrowContainer.classList.remove("active");
                    } else {
                        rightArrowContainer.classList.add("active");
                    }
                    };

                    rightArrow.addEventListener("click", () => {
                    tabsList.scrollLeft += 200;
                    manageIcons();
                    });

                    leftArrow.addEventListener("click", () => {
                    tabsList.scrollLeft -= 200;
                    manageIcons();
                    });

                    tabsList.addEventListener("scroll", manageIcons);

                    let dragging = false;

                    const drag = (e) => {
                    if (!dragging) return;
                    tabsList.classList.add("dragging");
                    tabsList.scrollLeft -= e.movementX;
                    };

                    tabsList.addEventListener("mousedown", () => {
                    dragging = true;
                    });

                    tabsList.addEventListener("mousemove", drag);

                    document.addEventListener("mouseup", () => {
                    dragging = false;
                    tabsList.classList.remove("dragging");
                    });
    </script>
@endsection
