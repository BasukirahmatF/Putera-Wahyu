@extends('layouts.home')
@section('title')
    Detail Tour - 
@endsection
@section('content')
@if($package->images != null)
    <div class="w-full max-w-7xl mx-auto md:mt-[1%] mt-0 md:px-5 px-0">
        <div id="animation-carousel" class="relative" data-carousel="slide">
            <div class="relative h-72 overflow-hidden md:h-[36rem] md:rounded-lg rounded-none">
                @foreach($package->images as $image)
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="{{ $image->url }}" class="absolute block w-full h-full object-cover" alt="">
                    </div>
                @endforeach
            </div>
            <div class="absolute z-30 flex space-x-3 -translate-x-1/2 bottom-5 left-1/2">
                @foreach($package->images as $index => $image)
                    <button type="button" class="w-4 h-2 rounded-md" aria-current="true" aria-label="Slide {{ $index }}" data-carousel-slide-to="{{ $index }}"></button>
                @endforeach
            </div>
            <div class="absolute md:top-[-240px] top-[-100px] left-4 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none">
                    <a href="{{ route('tour-packages.index') }}" class="inline-flex items-center -ml-1 w-8 h-8 rounded-full bg-white flex place-items-center place-content-center">
                        <svg class="mr-0.5 fill-none stroke-custom-yellow w-4 h-4" viewBox="0 0 7 12" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6.26765 11.793C5.96773 12.0787 5.49299 12.0672 5.2073 11.7672L0.205966 6.51678C-0.0699574 6.22711 -0.0699574 5.77187 0.205966 5.4822L5.2073 0.231735C5.49299 -0.0681872 5.96773 -0.0797238 6.26765 0.205968C6.56757 0.491659 6.57911 0.966392 6.29342 1.26631L1.78483 5.99949L6.29342 10.7327C6.57911 11.0326 6.56757 11.5073 6.26765 11.793Z">
                                </path>
                        </svg>
                    </a>
            </div>
            <div class="absolute md:top-[-240px] top-[-100px] right-4 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none">
                <button onclick="sharePage()" class="flex items-center place-items-center place-content-center w-8 h-8 rounded-full bg-white hover:bg-neutral-light2 active:bg-neutral-light2 focus:outline-none focus:border-neutral-light1 focus:ring focus:ring-bg-neutral-light1 transition" title="Bagikan">
                    <svg class="stroke-custom-yellow" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M11 4.50151C11 3.11996 12.12 2 13.5015 2C14.8831 2 16.003 3.11996 16.003 4.50151C16.003 5.88305 14.8831 7.00302 13.5015 7.00302C12.7015 7.00302 11.9892 6.62749 11.5313 6.0431L6.91501 8.35127C6.97044 8.55816 7 8.77563 7 9C7 9.22428 6.97047 9.44165 6.91508 9.64846L11.5327 11.9573C11.9903 11.3744 12.7014 11 13.5 11C14.8807 11 16 12.1193 16 13.5C16 14.8807 14.8807 16 13.5 16C12.1193 16 11 14.8807 11 13.5C11 13.2757 11.0295 13.0583 11.0849 12.8514L6.46742 10.5427C6.00973 11.1256 5.29859 11.5 4.5 11.5C3.11929 11.5 2 10.3807 2 9C2 7.61929 3.11929 6.5 4.5 6.5C5.29849 6.5 6.00955 6.87435 6.46725 7.45712L11.0845 5.1485C11.0294 4.94213 11 4.72525 11 4.50151ZM13.5015 3C12.6722 3 12 3.67225 12 4.50151C12 5.33077 12.6722 6.00302 13.5015 6.00302C14.3308 6.00302 15.003 5.33077 15.003 4.50151C15.003 3.67225 14.3308 3 13.5015 3ZM13.5 12C12.6716 12 12 12.6716 12 13.5C12 14.3284 12.6716 15 13.5 15C14.3284 15 15 14.3284 15 13.5C15 12.6716 14.3284 12 13.5 12ZM3 9C3 9.82843 3.67157 10.5 4.5 10.5C5.32843 10.5 6 9.82843 6 9C6 8.17157 5.32843 7.5 4.5 7.5C3.67157 7.5 3 8.17157 3 9Z" fill="#001E2B"></path>
                    </svg>
                    <span class="sr-only">Bagikan</span>
                </button>
            </div>
        </div>
    </div>
@endif


    <section class="w-full mx-auto max-w-7xl flex flex-col md:flex-row gap-4 px-3 py-5 md:px-5 md:py-7 bg-white mb-3 h-auto">
        <div class="space-y-2 w-full md:w-4/6 lg:w-3/4">
            <h2 class="text-xl md:text-2xl leading-tight font-bold line-clamp-2 text-primary">{{ $package->name }}</h2>
            <article class="space-y-4">
                <div class="category flex flex-row lg:mb-4 md:mb-4 mb-2 mt-2">
                    <div class="flex flex-row">
                        <svg class="my-auto md:w-[2vw] w-[6vw] md:h-[3.4vh] h-[3vh] fill-white bg-custom-yellow rounded-full p-1" viewBox="0 0 24 24" >
                        <path d="M12 2a7.181 7.181 0 0 1 7 7.333v.05c0 1.35-.37 2.675-1.069 3.83l-.731 1.02-5.2 7.238-5.2-7.233-.731-1.024A7.382 7.382 0 0 1 5 9.387v-.054A7.181 7.181 0 0 1 12 2zm0-2a9.171 9.171 0 0 0-9 9.333v.053a9.4 9.4 0 0 0 1.4 4.934l.773 1.08 5.8 8.067a1.259 1.259 0 0 0 2.057 0l5.8-8.067.77-1.08A9.4 9.4 0 0 0 21 9.387v-.054A9.171 9.171 0 0 0 12 0z"></path>
                        <path d="M12 14a5 5 0 1 1 0-10 5 5 0 0 1 0 10zm0-8a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"></path>
                        </svg>
                        <p class="ml-2 lg:text-md md:text-md my-auto text-gray-600 font-product">{{ $package->location_package }}</p>
                    </div>
                    <div class="ml-2 flex flex-row lg:mx-2 md:mx-2">
                            <svg class="my-auto md:w-[2vw] w-[6vw] md:h-[3.4vh] h-[3vh] fill-white bg-custom-yellow rounded-full p-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g id="_01_align_center" data-name="01 align center"><path d="M21,2H18V0H16V2H8V0H6V2H3A3,3,0,0,0,0,5V24H24V5A3,3,0,0,0,21,2ZM2,5A1,1,0,0,1,3,4H21a1,1,0,0,1,1,1V8H2ZM2,22V10H22V22Z"/><rect x="15" y="13" width="2" height="2"/><rect x="11" y="13" width="2" height="2"/><rect x="7" y="13" width="2" height="2"/><rect x="15" y="17" width="2" height="2"/><rect x="11" y="17" width="2" height="2"/><rect x="7" y="17" width="2" height="2"/></g></svg>
                            <p class="ml-2 lg:text-md text-md my-auto text-gray-600 font-medium">{{ $package->day }} Hari</p>
                    </div>
                    <div class="ml-2 flex flex-row lg:mx-2 md:mx-2">
                        <svg class="my-auto md:w-[2vw] w-[6vw] md:h-[3.4vh] h-[3vh] stroke-white bg-custom-yellow rounded-full p-1 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-width="2" d="M8 7V6a1 1 0 0 1 1-1h11a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1h-1M3 18v-7a1 1 0 0 1 1-1h11a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1Zm8-3.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z"/>
                          </svg>
                          
                        <p class="ml-2 lg:text-md text-md my-auto text-gray-600 font-normal">Rp{{ number_format($package->total_harga, '0', ',', '.') }}</p>
                    </div>
                </div>
                
                <div class="w-full h-fit bg-white flex flex-col mt-6">  
                    <div class="flex flex-col mt-4" id="konten-tempat">
                      <div class="flex  items-center md:w-[30%] mb-4">
                        <div class="w-2 h-4 bg-custom-yellow rounded-full mr-2"></div>
                        <h1 class="text-custom-yellow text-lg font-semibold">Informasi Perjalanan</h1>
                      </div>
                      <div class="px-4 py-2 bg-gray-100 bg-opacity-50 rounded-lg mb-4">
                        <p class="text-justify text-gray-200 antialiased font-light">
                            {!! $package->body !!}
                        </p>
                      </div>
                    </div>
                    <div class="flex items-center mb-4">
                        <div class="w-2 h-4 bg-custom-yellow rounded-full mr-2"></div>
                        <h1 class="text-custom-yellow text-lg font-semibold">Lainnya</h1>
                    </div>
                        <div class="px-4" id="accordion-flush" data-accordion="collapse" data-active-classes="bg-white dark:bg-gray-900 text-gray-900 dark:text-white" data-inactive-classes="text-gray-500 dark:text-gray-400">
                            <h2 id="accordion-flush-heading-1">
                                <button type="button" class="flex items-center justify-between w-full py-5 font-medium rtl:text-right text-gray-500 border-b border-gray-200 dark:text-gray-400 gap-3" data-accordion-target="#accordion-flush-body-1" aria-expanded="true" aria-controls="accordion-flush-body-1">
                                    <span>Paket Termasuk</span>
                                    <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                                    </svg>
                                </button>
                                </h2>
                                <div id="accordion-flush-body-1" class="hidden" aria-labelledby="accordion-flush-heading-1">
                                <div class="py-5 px-6 border-b border-gray-200">
                                    <ul class="text-gray-500 list-disc text-sm">
                                        <li>Biaya Tol,Parkir dan Retribusi.</li>
                                        <li>Akomodasi Transportasi dan Tiket Objek Wisata.</li>
                                    </ul>
                                </div>
                                </div>
    
                            <h2 id="accordion-flush-heading-2">
                            <button type="button" class="flex items-center justify-between w-full py-5 font-medium rtl:text-right text-gray-500 border-b border-gray-200 dark:text-gray-400 gap-3" data-accordion-target="#accordion-flush-body-2" aria-expanded="true" aria-controls="accordion-flush-body-2">
                                <span>Kebijakan Pembatalan Perjalanan</span>
                                <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                                </svg>
                            </button>
                            </h2>
                            <div id="accordion-flush-body-2" class="hidden" aria-labelledby="accordion-flush-heading-2">
                            <div class="py-5 px-6 border-b border-gray-200">
                                <ul class="text-gray-500 list-disc text-sm">
                                    <li>Untuk membatalkan pesanan silakan menghubungi <span><a class="text-custom-yellow hover:text-blue-800" href="{{ $setting->getValue('G_WHATSAPP_URL') }}">Kontak Kami.</a></span></li>
                                    <li>H-1 tidak ada pengembalian biaya tour</li>
                                    <li>H-3 pengembalian biaya tour 50%</li>
                                    <li>H-5 pengembalian biaya tour 80%</li>
                                </ul>
                            </div>
                            </div>
                            <h2 id="accordion-flush-heading-3">
                            <button type="button" class="flex items-center justify-between w-full py-2 font-medium rtl:text-right text-gray-500 dark:text-gray-400 gap-3" data-accordion-target="#accordion-flush-body-3" aria-expanded="false" aria-controls="accordion-flush-body-3">
                                <span>Kebijakan Perubahan Jadwal Perjalanan</span>
                                <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                                </svg>
                            </button>
                            </h2>
                            <div id="accordion-flush-body-3" class="hidden" aria-labelledby="accordion-flush-heading-3">
                            <div class="py-5 px-6 dark:border-gray-700">
                                <ul class="text-gray-500 list-disc text-sm">
                                    <li>Dapat berubah sewaktu - waktu disesuaikan dengan kondisi perjalanan overland.</li>
                                    <li>Hanya bisa melakukan perubahan jadwal, bukan untuk mengubah destinasi.</li>
                                    <li>Pengajuan jadwal baru akan dikonfirmasi kepada Anda selambat-lambatnya 2x24 jam.</li>
                                </ul>
                            </div>
                            </div>
                        </div>
                </div>
            </article>
        </div>
        <div class="w-full md:w-2/6 lg:w-1/4 md:mt-[4.6%]">
            <div class="top-32 sticky z-[30]">
                <livewire:package-item :package="$package"/>
            </div>
        </div>
    </section>

    <script>
        function sharePage() {
            const url = window.location.href;
            if (navigator.share) {
                navigator.share({
                    title: '{{ $package->name }}',
                    url: url
                }).then(() => {
                    console.log('Berhasil dibagikan');
                }).catch((error) => {
                    console.error('Gagal membagikan', error);
                });
            } else {
                prompt('Salin dan bagikan:', url);
            }
        }
        </script>
@endsection