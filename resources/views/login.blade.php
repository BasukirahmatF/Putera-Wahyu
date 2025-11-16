@extends('layouts.home')
@section('title')
    Masuk - 
@endsection
@section('content')
    <div class="w-full m-auto max-w-7xl px-2 flex flex-col md:flex-row justify-center md:gap-8 gap-0 items-center min-h-[40rem]">
        <div class="p-1 bg-white rounded-lg mr-0 md-mr-8">
            <img src="{{ asset('images/imglogin.svg') }}" loading="lazy" alt="" class="w-60 lg:w-96 h-30 lg:h-60">
        </div>
        <form method="POST" action="{{ route('customer.login') }}" class="w-full md:w-2/5 p-6 bg-white">
            @csrf
            <div class="mb-8 text-center">
                <div class="mb-6 text-left text-center">
                    <h1 class="text-xl font-semibold lg:text-3xl lg:font-bold">
                        Masuk
                    </h1>
                </div>
            </div>
            @if (session()->has('message'))
                <x-alert type="{{ session()->get('message.type') }}" message="{{ session()->get('message.message') }}" />
            @endif
            <div class="mb-5 relative z-0 group">
                <input type="email" id="email" autocomplete="off" class="bg-gray-50 block p-2 w-full text-sm text-gray-900 bg-transparent border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer rounded-lg @error('email') border-red-500 @enderror" placeholder="" name="email" value="">
                <label for="email" class="peer-focus:font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-8 translate-x-0 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:-translate-y-1 peer-focus:scale-75 peer-focus:-translate-y-8 peer-focus:translate-x-3 peer-placeholder-shown:translate-x-3">Email</label>
                @error('email')
                    <p class="mt-1 mb-1 text-sm text-red-600 dark:text-red-500"><span class="font-medium">Harap isi Email terlebih dahulu.</p>
                @enderror
            </div>
            <div class="mb-2 relative z-0 group">
                <input type="password" id="password" class="bg-gray-50 block p-2 w-full text-sm text-gray-900 bg-transparent border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer rounded-lg @error('password') border-red-500 @enderror" placeholder="" name="password" value="">
                <label for="password" class="peer-focus:font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-8 translate-x-0 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:-translate-y-1 peer-focus:scale-75 peer-focus:-translate-y-8 peer-focus:translate-x-3 peer-placeholder-shown:translate-x-3">Password</label>
                <button class="border-none text-gray-700 text-xs absolute top-[35%] right-3 @error('password') top-[20%] @enderror" type="button" id="password-toggle" onclick="togglePasswordVisibility()">
                    <span id="eye-icon" class="inline-block w-4 mx-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" id="eye-open">
                            <path d="M38.8 5.1C28.4-3.1 13.3-1.2 5.1 9.2S-1.2 34.7 9.2 42.9l592 464c10.4 8.2 25.5 6.3 33.7-4.1s6.3-25.5-4.1-33.7L525.6 386.7c39.6-40.6 66.4-86.1 79.9-118.4c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C465.5 68.8 400.8 32 320 32c-68.2 0-125 26.3-169.3 60.8L38.8 5.1zm151 118.3C226 97.7 269.5 80 320 80c65.2 0 118.8 29.6 159.9 67.7C518.4 183.5 545 226 558.6 256c-12.6 28-36.6 66.8-70.9 100.9l-53.8-42.2c9.1-17.6 14.2-37.5 14.2-58.7c0-70.7-57.3-128-128-128c-32.2 0-61.7 11.9-84.2 31.5l-46.1-36.1zM394.9 284.2l-81.5-63.9c4.2-8.5 6.6-18.2 6.6-28.3c0-5.5-.7-10.9-2-16c.7 0 1.3 0 2 0c44.2 0 80 35.8 80 80c0 9.9-1.8 19.4-5.1 28.2zm9.4 130.3C378.8 425.4 350.7 432 320 432c-65.2 0-118.8-29.6-159.9-67.7C121.6 328.5 95 286 81.4 256c8.3-18.4 21.5-41.5 39.4-64.8L83.1 161.5C60.3 191.2 44 220.8 34.5 243.7c-3.3 7.9-3.3 16.7 0 24.6c14.9 35.7 46.2 87.7 93 131.1C174.5 443.2 239.2 480 320 480c47.8 0 89.9-12.9 126.2-32.5l-41.9-33zM192 256c0 70.7 57.3 128 128 128c13.3 0 26.1-2 38.2-5.8L302 334c-23.5-5.4-43.1-21.2-53.7-42.3l-56.1-44.2c-.2 2.8-.3 5.6-.3 8.5z"/>
                        </svg>
                    </span>
                </button> 
            </div>
                @error('password')
                <p class="mt-1 mb-1 text-sm text-red-600 dark:text-red-500"><span class="font-medium">Harap masukkan Password terlebih dahulu.</p>
                @enderror               
            <div class="mb-6 flex justify-between ">
                <div class="flex items-start mt-2">
                    <div class="hidden md:block justify-center">
                        <div class="text-sm font-normal text-gray-500 text-center">Belum punya akun?
                            <a href="{{ route('customer.signup') }}"
                                class="text-custom-yellow hover:text-gray-700 font-semibold rounded-full text-xs md:text-sm w-full text-center">Daftar</a>
                        </div>
                    </div>
                </div>
                <a href="{{ route('customer.forgot-password.index') }}"
                    class="text-xs md:text-sm font-medium text-custom-blue dark:text-gray-300 underline pt-2 pr-2 md:pr-0">
                    Lupa Password?
                </a>
            </div>
            <button type="submit" class="text-white bg-custom-yellow focus:ring-1 focus:outline-none font-semibold rounded-md text-base w-full px-5 py-2 text-center">Masuk</button>
            <div class="block md:hidden pt-4 justify-center">
                <div class="text-xs md:text-sm font-normal text-gray-500 text-center">Belum punya akun?
                    <a href="{{ route('customer.signup') }}"
                        class="text-custom-yellow hover:text-gray-700 font-semibold text-xs md:text-sm w-full text-center">Daftar</a>
                </div>
            </div>
        </form>
    </div>
    <script>
        function togglePasswordVisibility() {
             var passwordInput = document.getElementById("password");
             var eyeIcon = document.getElementById("eye-icon");
 
             if (passwordInput.type === "password") {
                 passwordInput.type = "text";
                 eyeIcon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" id="eye-closed">' +
                     '<path d="M288 80c-65.2 0-118.8 29.6-159.9 67.7C89.6 183.5 63 226 49.4 256c13.6 30 40.2 72.5 78.6 108.3C169.2 402.4 222.8 432 288 432s118.8-29.6 159.9-67.7C486.4 328.5 513 286 526.6 256c-13.6-30-40.2-72.5-78.6-108.3C406.8 109.6 353.2 80 288 80zM95.4 112.6C142.5 68.8 207.2 32 288 32s145.5 36.8 192.6 80.6c46.8 43.5 78.1 95.4 93 131.1c3.3 7.9 3.3 16.7 0 24.6c-14.9 35.7-46.2 87.7-93 131.1C433.5 443.2 368.8 480 288 480s-145.5-36.8-192.6-80.6C48.6 356 17.3 304 2.5 268.3c-3.3-7.9-3.3-16.7 0-24.6C17.3 208 48.6 156 95.4 112.6zM288 336c44.2 0 80-35.8 80-80s-35.8-80-80-80c-.7 0-1.3 0-2 0c1.3 5.1 2 10.5 2 16c0 35.3-28.7 64-64 64c-5.5 0-10.9-.7-16-2c0 .7 0 1.3 0 2c0 44.2 35.8 80 80 80zm0-208a128 128 0 1 1 0 256 128 128 0 1 1 0-256z"/>' +
                     '</svg>';
             } else {
                 passwordInput.type = "password";
                 eyeIcon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" id="eye-open">' +
                     '<path d="M38.8 5.1C28.4-3.1 13.3-1.2 5.1 9.2S-1.2 34.7 9.2 42.9l592 464c10.4 8.2 25.5 6.3 33.7-4.1s6.3-25.5-4.1-33.7L525.6 386.7c39.6-40.6 66.4-86.1 79.9-118.4c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C465.5 68.8 400.8 32 320 32c-68.2 0-125 26.3-169.3 60.8L38.8 5.1zm151 118.3C226 97.7 269.5 80 320 80c65.2 0 118.8 29.6 159.9 67.7C518.4 183.5 545 226 558.6 256c-12.6 28-36.6 66.8-70.9 100.9l-53.8-42.2c9.1-17.6 14.2-37.5 14.2-58.7c0-70.7-57.3-128-128-128c-32.2 0-61.7 11.9-84.2 31.5l-46.1-36.1zM394.9 284.2l-81.5-63.9c4.2-8.5 6.6-18.2 6.6-28.3c0-5.5-.7-10.9-2-16c.7 0 1.3 0 2 0c44.2 0 80 35.8 80 80c0 9.9-1.8 19.4-5.1 28.2zm9.4 130.3C378.8 425.4 350.7 432 320 432c-65.2 0-118.8-29.6-159.9-67.7C121.6 328.5 95 286 81.4 256c8.3-18.4 21.5-41.5 39.4-64.8L83.1 161.5C60.3 191.2 44 220.8 34.5 243.7c-3.3 7.9-3.3 16.7 0 24.6c14.9 35.7 46.2 87.7 93 131.1C174.5 443.2 239.2 480 320 480c47.8 0 89.9-12.9 126.2-32.5l-41.9-33zM192 256c0 70.7 57.3 128 128 128c13.3 0 26.1-2 38.2-5.8L302 334c-23.5-5.4-43.1-21.2-53.7-42.3l-56.1-44.2c-.2 2.8-.3 5.6-.3 8.5z"/>' +
 
                     '</svg>';
             }
         }
 
    </script>
@endsection
