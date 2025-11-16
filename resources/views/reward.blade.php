@extends('layouts.home')
@section('content')

<div class="max-w-7xl mx-auto md:py-5 px-6">
    <div class="flex items-center bg-gray-200 bg-opacity-20 mt-4 p-3 rounded-sm gap-1">
        <img src="{{asset('images/sales.png')}}" class="w-[28px] h-auto">
        <p class="md:text-md text-sm">Dengan meningkatkan Keanggotan Anda, Akan lebih terasa jika digunakan! 
            <a class="text-custom-yellow" href="{{route('blog.index')}}">Lihat Promo.</a>
        </p>
    </div>
</div>
<div class="max-w-7xl mx-auto md:mt-2 mt-6 md:py-5 px-6">
    <p class="text-orange-400 md:text-1xl text-sm font-bold text-gray-800 md:mt-2 mt-0">Mekanisme Keanggotaan</p>
    <p class="md:text-2xl text-md font-bold md:mt-2 mt-0">Dapatkan hadiah dari program loyalitas kami!</p>
    @auth
        <div class="mt-4 bg-blue-100 text-blue-800 p-2 rounded-md inline-block">
        Anda mendapatkan Reward Member Silver
        </div>
    @endauth
</div>
<div class="max-w-7xl mx-auto md:pb-5 px-6">
    <div class="bg-orange-200 bg-opacity-20">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6 p-4">
            <div class="p-4">
                <div class="flex items-center mb-4">
                    <div class="flex-grow h-0.5 bg-gray-200 dark:bg-gray-700"></div>
                    <div class="py-2 px-4 z-10 flex items-center justify-center w-4 h-4 bg-gray-100  rounded-full ring-0 ring-white dark:bg-blue-900 sm:ring-8 dark:ring-gray-900 shrink-0">
                        <p class="text-slate-600">0%</p>
                    </div>
                    <div class="flex-grow h-0.5 bg-gray-200 dark:bg-gray-700"></div>
                </div>
                
                <div class="flex flex-col items-center justify-center">
                    <div class="p-2">
                        <img src="{{asset('images/badge/newbie.png')}}" class="w-[64px] h-[38px]">
                    </div>
                    <h3 class="md:text-xl text-base font-bold text-slate-600">Newbie</h3>
                </div>
                <p class="text-gray-600 mt-2 text-center">Tingkat Untuk <span class="font-bold">Akun Baru</span></p>
             </div>
            <div class="p-4">
                <div class="flex items-center mb-4">
                    <div class="flex-grow h-0.5 bg-gray-200 dark:bg-gray-700"></div>
                    <div class="py-2 px-4 z-10 flex items-center justify-center w-4 h-4 bg-gray-100 rounded-full ring-0 ring-white dark:bg-blue-900 sm:ring-8 dark:ring-gray-900 shrink-0">
                    <p class="text-blue-600">5%</p>
                    </div>
                    <div class="flex-grow h-0.5 bg-gray-200 dark:bg-gray-700"></div>
                </div>
                
                <div class="flex flex-col items-center justify-center">
                    <div class="p-2">
                        <img src="{{asset('images/badge/bronze.png')}}" class="w-[64px] h-[38px]">
                    </div>
                    <h3 class="md:text-xl text-base font-bold text-blue-600">Bronze</h3>
                </div>
                <p class="text-gray-600 mt-2 text-center">Aktif setelah <span class="font-bold">3 pemesanan</span></p>
                
            </div>
            <div class="p-4">
                <div class="flex items-center mb-4">
                    <div class="flex-grow h-0.5 bg-gray-200 dark:bg-gray-700"></div>
                    <div class="py-2 px-4 z-10 flex items-center justify-center w-4 h-4 bg-gray-100 rounded-full ring-0 ring-white dark:bg-blue-900 sm:ring-8 dark:ring-gray-900 shrink-0">
                        <p class="text-purple-600">10%</p>
                    </div>
                    <div class="flex-grow h-0.5 bg-gray-200 dark:bg-gray-700"></div>
                </div>
                
                <div class="flex flex-col items-center justify-center">
                    <div class="p-2">
                        <img src="{{asset('images/badge/silver.png')}}" class="w-[64px] h-[38px]">
                    </div>
                    <h3 class="md:text-xl text-base font-bold text-purple-600">Silver</h3>
                </div>
                <p class="text-gray-600 mt-2 text-center">Aktif setelah <span class="font-bold">5 pemesanan</span></p>
                
            </div>
            <div class="p-4">
                <div class="flex items-center mb-4">
                    <div class="flex-grow h-0.5 bg-gray-200 dark:bg-gray-700"></div>
                    <div class="py-2 px-4 z-10 flex items-center justify-center w-4 h-4 bg-gray-100 rounded-full ring-0 ring-white dark:bg-blue-900 sm:ring-8 dark:ring-gray-900 shrink-0">
                    <p class="text-amber-600">15%</p>
                    </div>
                    <div class="flex-grow h-0.5 bg-gray-200 dark:bg-gray-700"></div>
                </div>
                
                <div class="flex flex-col items-center justify-center">
                    <div class="p-2">
                        <img src="{{asset('images/badge/gold.png')}}" class="w-[64px] h-[38px]">
                    </div>
                    <h3 class="md:text-xl text-base font-bold text-amber-600">Gold</h3>
                </div>
                <p class="text-gray-600 mt-2 text-center">Aktif setelah <span class="font-bold">7 pemesanan</span></p>
            
            </div>
        
        </div>
  
        <div class="max-w-7xl mx-auto md:pb-5 px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
                <div class="bg-slate-400 rounded-t-md">
                    <div class="flex items-center justify-center">
                        <h3 class="text-md font-light">Newbie</h3>
                    </div>
                    <div class="bg-white shadow-md rounded-sm border b-2 p-4 md:h-[18vh] h-[16vh]">
                    
                        <ul class="mt-4 space-y-2">
                            <li class="flex items-center justify-center">
                                <i class="bg-blue-200 p-1 rounded-full mr-2"></i>
                                <span class="text-gray-500 lg:text-md text-sm">Diperlukan peningkatan Akun.</span>
                            </li>
                        
                        </ul>
                    </div>
                </div>
                <div class="bg-blue-500 rounded-t-md">
                    <div class="flex items-center justify-center">
                        <h3 class="text-md font-light">Bronze</h3>
                    </div>
                    <div class="bg-white shadow-md rounded-sm border b-2 p-4 md:h-[18vh] h-[16vh]">
                    
                        <ul class="mt-4 space-y-2">
                            <li class="flex items-center justify-center">
                                <i class="bg-blue-200 p-1 rounded-full mr-2"></i>
                                <span class="text-gray-500 lg:text-md text-sm">Bebas Biaya Admin untuk Refund.</span>
                            </li>
                            <li class="flex items-center justify-center">
                                <i class="bg-blue-200 p-1 rounded-full mr-2"></i>
                                <span class="text-gray-500 lg:text-md text-sm">Diskon Pemesanan Per Item 5%.</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="bg-purple-500 rounded-t-md">
                    <div class="flex items-center justify-center">
                        <h3 class="text-md font-light">Silver</h3>
                    </div>
                    <div class="bg-white shadow-md rounded-sm border b-2 p-4 md:h-[18vh] h-[16vh]">
                    
                        <ul class="mt-4 space-y-2">
                            <li class="flex items-center justify-center">
                                <i class="bg-blue-200 p-1 rounded-full mr-2"></i>
                                <span class="text-gray-500 lg:text-md text-sm">Bebas Biaya Admin untuk Refund.</span>
                            </li>
                            <li class="flex items-center justify-center">
                                <i class="bg-blue-200 p-1 rounded-full mr-2"></i>
                                <span class="text-gray-500 lg:text-md text-sm">Diskon Pemesanan Per Item 10%.</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="bg-amber-500 rounded-t-md">
                    <div class="flex items-center justify-center">
                        <h3 class="text-md font-light">Gold</h3>
                    </div>
                    <div class="bg-white shadow-md rounded-sm border b-2 p-4 md:h-[18vh] h-[16vh]">
                        <ul class="mt-4 space-y-2">
                            <li class="flex items-center justify-center">
                                <i class="bg-blue-200 p-1 rounded-full mr-2"></i>
                                <span class="text-gray-500 lg:text-md text-sm">Bebas Biaya Admin untuk Refund.</span>
                            </li>
                            <li class="flex items-center justify-center">
                                <i class="bg-blue-200 p-1 rounded-full mr-2"></i>
                                <span class="text-gray-500 lg:text-md text-sm">Diskon Pemesanan Per Item 15%.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<div class="max-w-7xl mx-auto md:mt-2 mt-6 md:py-2 px-6">
    <p class="text-orange-400 md:text-1xl text-sm font-bold text-gray-800 md:mt-2 mt-0">Raih Manfaat Keanggotaan</p>
</div> 
<div class="max-w-7xl mx-auto md:mt-2 mt-6 md:py-2 px-6 grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="flex flex-col items-center justify-center">
        <div class="p-2">
            <img src="{{asset('images/Frame 1.svg')}}" class="md:w-64 w-40 h-64">
        </div>
        <span class="flex items-center justify-center w-8 h-8 border border-blue-600 rounded-full shrink-0 dark:border-blue-500">
            1
        </span>
        <p class="text-gray-600 mt-2 text-center">Pilih Item <span class="font-bold">Keinginanmu</span></p>
    </div>
    <div class="flex flex-col items-center justify-center">
        <div class="p-2">
            <img src="{{asset('images/Frame 2.svg')}}" class="md:w-64 w-40 h-64">
        </div>
        <span class="flex items-center justify-center w-8 h-8 border border-blue-600 rounded-full shrink-0 dark:border-blue-500">
            2
        </span>
        <p class="text-gray-600 mt-2 text-center">Terdapat potongan Keanggotaan <span class="font-bold">Yang Dicapai</span></p>
    </div>
    <div class="flex flex-col items-center justify-center">
        <div class="p-2">
            <img src="{{asset('images/Frame 3.svg')}}" class="md:w-64 w-40 h-64">
        </div>
        <span class="flex items-center justify-center w-8 h-8 border border-blue-600 rounded-full shrink-0 dark:border-blue-500">
            3
        </span>
        <p class="text-gray-600 mt-2 text-center">Selesai Transaksi <span class="font-bold">Penggunaan Mudah</span></p>
    </div>
</div>

    
   
    
@endsection