@extends('layouts.home')

@section('content')
    <div class="w-full mx-auto max-w-7xl px-2 py-10 h-min">
        <div class="mx-auto max-w-7xl bg-white flex flex-col md:flex-row gap-2 ">
            <div class="px-4 py-6 border border-b-0 border-gray-200 rounded-lg shadow w-full md:w-1/4 h-fit">
                <div class="flex flex-row w-full justify-center">
                </div>
                <div class="mb-6 text-center">
                    <div class="text-1xl font-extrabold">Hai, {{ auth()->user()->name }}</div>
                    <div class="mt-2 justify-center items-center">
                        @if(auth()->user()->id_membership == 1)
                        <div class="items-center justify-center bg-slate-300 bg-opacity-25 rounded-md h-fit p-2 gap-2">
                           <div class="flex items-center justify-center gap-2">
                               <img src="{{asset('images/badge/newbie.png')}}" class="w-[36px] h-[24px]">
                                <span class="text-sm text-gray-600 font-mediumbold">Newbie</span>
                           </div>
                           <p class="text-xs">Selesaikan 3 pemesanan ke Tingkat Bronze</p>
                            <ol class="flex items-center mx-auto mt-2 w-9/12">
                                <li class="flex w-full items-center text-blue-600 dark:text-blue-500 after:content-[''] after:w-full after:h-1 after:border-b after:border-blue-100 after:border-4 after:inline-block dark:after:border-blue-800">
                                    <span class="flex items-center justify-center w-3 h-3 bg-blue-100 rounded-full lg:h-5 lg:w-5 dark:bg-blue-800 shrink-0">
                                        <svg class="w-2 h-2 text-blue-600 lg:w-3 lg:h-3 dark:text-blue-300" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 12">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5.917 5.724 10.5 15 1.5"/>
                                        </svg>
                                    </span>
                                </li>
                                <li class="flex items-center">
                                    <span class="flex items-center justify-center w-3 h-3 bg-gray-300 rounded-full lg:h-5 lg:w-5 dark:bg-gray-700 shrink-0">
                                        <svg class="w-2 h-2 text-gray-500 lg:w-3 lg:h-3 dark:text-gray-100" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                                            <path d="M16 1h-3.278A1.992 1.992 0 0 0 11 0H7a1.993 1.993 0 0 0-1.722 1H2a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2ZM7 2h4v3H7V2Zm5.7 8.289-3.975 3.857a1 1 0 0 1-1.393 0L5.3 12.182a1.002 1.002 0 1 1 1.4-1.436l1.328 1.289 3.28-3.181a1 1 0 1 1 1.392 1.435Z"/>
                                        </svg>
                                    </span>
                                </li>
                            </ol>
                        </div>
                        @elseif(auth()->user()->id_membership == 2)
                        <div class="items-center justify-center bg-blue-300 bg-opacity-25 rounded-md h-fit p-2 gap-2">
                            <div class="flex items-center justify-center gap-2">
                            <img src="{{asset('images/badge/bronze.png')}}" class="w-[36px] h-[24px]">
                            <span class="text-sm text-gray-600 font-mediumbold">Bronze</span>
                            </div>
                            <p class="text-xs">Selesaikan 5 pemesanan ke Tingkat Silver</p>
                            <ol class="flex items-center mx-auto mt-2 w-9/12">
                                <li class="flex w-full items-center text-blue-600 dark:text-blue-500 after:content-[''] after:w-full after:h-1 after:border-b after:border-slate-300 after:border-4 after:inline-block dark:after:border-blue-800">
                                    <span class="flex items-center justify-center w-3 h-3 bg-slate-300 rounded-full lg:h-5 lg:w-5 dark:bg-blue-800 shrink-0">
                                        <svg class="w-2 h-2 text-blue-600 lg:w-3 lg:h-3 dark:text-blue-300" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 12">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5.917 5.724 10.5 15 1.5"/>
                                        </svg>
                                    </span>
                                </li>
                                <li class="flex items-center">
                                    <span class="flex items-center justify-center w-3 h-3 bg-gray-300 rounded-full lg:h-5 lg:w-5 dark:bg-gray-700 shrink-0">
                                        <svg class="w-2 h-2 text-gray-500 lg:w-3 lg:h-3 dark:text-gray-100" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                                            <path d="M16 1h-3.278A1.992 1.992 0 0 0 11 0H7a1.993 1.993 0 0 0-1.722 1H2a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2ZM7 2h4v3H7V2Zm5.7 8.289-3.975 3.857a1 1 0 0 1-1.393 0L5.3 12.182a1.002 1.002 0 1 1 1.4-1.436l1.328 1.289 3.28-3.181a1 1 0 1 1 1.392 1.435Z"/>
                                        </svg>
                                    </span>
                                </li>
                            </ol>
                        </div>
                        @elseif(auth()->user()->id_membership == 3)
                        <div class="items-center justify-center bg-violet-300 bg-opacity-25 rounded-md h-fit p-2 gap-2">
                            <div class="flex items-center justify-center gap-2">
                            <img src="{{asset('images/badge/silver.png')}}" class="w-[36px] h-[24px]">
                            <span class="text-sm text-gray-600 font-mediumbold">Silver</span>
                            </div>
                            <p class="text-xs">Selesaikan 7 pemesanan ke Tingkat Gold</p>
                            <ol class="flex items-center mx-auto mt-2 w-9/12">
                                <li class="flex w-full items-center text-blue-600 dark:text-blue-500 after:content-[''] after:w-full after:h-1 after:border-b after:border-blue-100 after:border-4 after:inline-block dark:after:border-blue-800">
                                    <span class="flex items-center justify-center w-3 h-3 bg-blue-100 rounded-full lg:h-5 lg:w-5 dark:bg-blue-800 shrink-0">
                                        <svg class="w-2 h-2 text-blue-600 lg:w-3 lg:h-3 dark:text-blue-300" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 12">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5.917 5.724 10.5 15 1.5"/>
                                        </svg>
                                    </span>
                                </li>
                                <li class="flex items-center">
                                    <span class="flex items-center justify-center w-3 h-3 bg-gray-300 rounded-full lg:h-5 lg:w-5 dark:bg-gray-700 shrink-0">
                                        <svg class="w-2 h-2 text-gray-500 lg:w-3 lg:h-3 dark:text-gray-100" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                                            <path d="M16 1h-3.278A1.992 1.992 0 0 0 11 0H7a1.993 1.993 0 0 0-1.722 1H2a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2ZM7 2h4v3H7V2Zm5.7 8.289-3.975 3.857a1 1 0 0 1-1.393 0L5.3 12.182a1.002 1.002 0 1 1 1.4-1.436l1.328 1.289 3.28-3.181a1 1 0 1 1 1.392 1.435Z"/>
                                        </svg>
                                    </span>
                                </li>
                            </ol>
                        </div>
                        @elseif(auth()->user()->id_membership == 4)
                        <div class="items-center justify-center bg-orange-300 bg-opacity-25 rounded-md h-fit p-2 gap-2">
                            <div class="flex items-center justify-center gap-2">
                            <img src="{{asset('images/badge/gold.png')}}" class="w-[36px] h-[24px]">
                            <span class="text-sm text-gray-600 font-mediumbold">Gold</span>
                            </div>
                            <p class="text-xs">Selamat Menikmati Discount Membership</p>
                           
                        </div>
                        @endif
                    </div>
                    

                </div>
                <div class=" flex flex-col gap-1">
                    <a href="{{ route('customer.profile') }}" class=" rounded-lg flex py-2 px-6 hover:bg-gray-200 text-center">
                        <svg class="w-6 h-6 text-gray-800 dark:text-white mr-6" viewBox="0 0 24 24" fill="#25314C" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.009 10.75a4.25 4.25 0 1 1 4.25-4.25 4.255 4.255 0 0 1-4.25 4.25Zm0-7a2.75 2.75 0 1 0 2.75 2.75 2.752 2.752 0 0 0-2.75-2.75ZM19.75 21v-2.981c0-2.662-1.506-5.769-5.75-5.769h-4c-4.244 0-5.75 3.107-5.75 5.769V21a.75.75 0 0 0 1.5 0v-2.981A3.958 3.958 0 0 1 10 13.75h4a3.958 3.958 0 0 1 4.25 4.269V21a.75.75 0 0 0 1.5 0Z">
                            </path>
                        </svg>
                        <span class="ml-1">Akun</span>
                    </a>
                    <a href="{{ route('customer.orders') }}" class="rounded-lg flex py-2 px-6 hover:bg-gray-200 text-center">
                        <svg class="w-6 h-6 text-gray-800 dark:text-white mr-6" viewBox="0 0 24 24" fill="#25314C" xmlns="http://www.w3.org/2000/svg"><path d="M16.75 11a.75.75 0 0 1-.75.75H8a.75.75 0 0 1 0-1.5h8a.75.75 0 0 1 .75.75ZM13 14.25H8a.75.75 0 0 0 0 1.5h5a.75.75 0 0 0 0-1.5Zm8.75-7.424v11.848c0 2.628-1.448 4.076-4.078 4.076H6.328c-2.628 0-4.078-1.45-4.078-4.076V6.826C2.25 4.2 3.7 2.75 6.328 2.75h.478V2a.75.75 0 0 1 1.5 0v.75h2.944V2a.75.75 0 0 1 1.5 0v.75h2.944V2a.75.75 0 0 1 1.5 0v.75h.478c2.628 0 4.078 1.45 4.078 4.076Zm-1.5 0c0-1.8-.771-2.576-2.578-2.576h-.478V5a.75.75 0 1 1-1.5 0v-.75H12.75V5a.75.75 0 0 1-1.5 0v-.75H8.306V5a.75.75 0 1 1-1.5 0v-.75h-.478c-1.807 0-2.578.771-2.578 2.576v11.848c0 1.8.771 2.576 2.578 2.576h11.344c1.807 0 2.578-.771 2.578-2.576Z"></path></svg>
                        <span class="ml-1">Pesanan Saya</span>
                    </a>
                    <a href="{{ route('customer.password.view') }}" class=" rounded-lg flex py-2 px-6 hover:bg-gray-200 text-center">
                        <svg class="w-6 h-6 text-gray-800 dark:text-white mr-6" viewBox="0 0 24 24" fill="#25314C" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.75 8.304V7c0-2.619-2.131-4.75-4.75-4.75S7.25 4.381 7.25 7v1.304c-1.938.257-3 1.542-3 3.696v6c0 2.418 1.332 3.75 3.75 3.75h8c2.418 0 3.75-1.332 3.75-3.75v-6c0-2.153-1.062-3.438-3-3.696ZM12 3.75A3.254 3.254 0 0 1 15.25 7v1.25h-6.5V7A3.254 3.254 0 0 1 12 3.75ZM18.25 18c0 1.577-.673 2.25-2.25 2.25H8c-1.577 0-2.25-.673-2.25-2.25v-6c0-1.577.673-2.25 2.25-2.25h8c1.577 0 2.25.673 2.25 2.25v6Zm-4.98-4c0 .412-.212.76-.52.987V17a.75.75 0 0 1-1.5 0v-2.038a1.228 1.228 0 0 1-.485-.962c0-.69.555-1.25 1.245-1.25h.01c.69 0 1.25.56 1.25 1.25Z">
                            </path>
                        </svg>
                        <span class="ml-1">Kata Sandi</span>
                    </a>
                </div>
                <form method="POST" action="{{ route('customer.logout') }}" class="md:block hidden pt-10">
                    @csrf
                    <input type="hidden" name="">
                    <button type="submit" class="rounded-lg shadow p-2 border w-full bg-custom-blue text-white hover:bg-gray-600 text-center flex justify-center gap-2">
                       <span><svg class="w-6 h-6 text-gray-800 dark:text-white fill-white" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M15.75 17v1A3.383 3.383 0 0 1 12 21.75H6A3.383 3.383 0 0 1 2.25 18V6A3.383 3.383 0 0 1 6 2.25h6A3.383 3.383 0 0 1 15.75 6v1a.75.75 0 0 1-1.5 0V6c0-1.577-.673-2.25-2.25-2.25H6c-1.577 0-2.25.673-2.25 2.25v12c0 1.577.673 2.25 2.25 2.25h6c1.577 0 2.25-.673 2.25-2.25v-1a.75.75 0 0 1 1.5 0Zm5.942-4.713a.751.751 0 0 0 0-.574.771.771 0 0 0-.162-.244l-3-3a.75.75 0 0 0-1.06 1.06l1.719 1.72H8a.75.75 0 0 0 0 1.5h11.189L17.47 14.47a.75.75 0 1 0 1.06 1.06l3-3a.771.771 0 0 0 .162-.243Z"></path></svg></span> Keluar
                    </button>
                </form>
            </div>
            <div class="w-full md:w-3/4 md:mt-0 mt-2">
                @yield('main')
            </div>
        </div>
    </div>
@endsection
