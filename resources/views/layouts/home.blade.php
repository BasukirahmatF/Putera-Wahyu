<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        {{-- <meta name="description" content="{{ $setting->getValue('G_SITE_META_DESC') }}">
        <meta name="keywords" content="{{ $setting->getValue('G_SITE_META_KEYWORD') }}"> --}}
        <meta name="author" content="{{ $setting->getValue('G_SITE_NAME') }}">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @yield('meta')
        <title>@yield('title') {{ $setting->getValue('G_SITE_NAME') }}</title>
        <link href="https://fonts.cdnfonts.com/css/product-sans" rel="stylesheet">
        <link href="https://unpkg.com/tailwindcss@1.8.10/dist/tailwind.min.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
        @vite(['resources/js/frontpage.jsx'])
        @yield('css')
        @stack('style')
        @livewireStyles
        <wireui:scripts />
        <script src="//unpkg.com/alpinejs" defer></script>
    </head>
    <body class="antialiased">
        @if(request()->cookie('accept') == null)
        <div class="fixed z-40 bottom-16 w-full" id="show-cookie">
            <div class="p-4 bg-white shadow-2xl border-2 border-gray-100 rounded-lg max-w-2xl mx-auto ease-out duration-300">
                <div class="flex flex-col gap-2">
                    <div class="text-sm font-thin text-center">Situs web ini menggunakan cookie untuk meningkatkan pengalaman Anda. Beberapa di antaranya penting dan ada pula yang digunakan untuk memberikan Anda pengalaman liburan yang disesuaikan.</div>
                    <button class="border-2 py-2 px-3 w-2/12 rounded-full font-bold bg-custom-yellow sm:mx-auto text-sm" id="cookie">Mengerti</button>
                </div>
            </div>
        </div>
        @endif
        <div class="loader-container duration-2000 fixed z-50 flex h-screen w-screen items-center justify-center bg-white opacity-100 transition-opacity">
            <div class="relative">
                <img src="{{ asset('images/loaderlogo.svg') }}" alt="Your Image" class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 p-6" />
                <svg aria-hidden="true" class="w-40 h-40 animate-spin fill-custom-yellow text-gray-100" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor"/>
                    <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill" />
                </svg>
            </div>
        </div>
        <div class="w-full justify-center flex flex-col h-full main-content bg-white">
            @include('layouts.partials.header')
            <div class="min-h-[20rem]">
            @yield('content')
            </div>
            @include('layouts.partials.footer')
        </div>
        
        <script>
            const loaderContainer = document.querySelector('.loader-container');
            const mainContainer = document.querySelector('.main-content');
            loaderContainer.classList.remove('hidden');
            mainContainer.style.display = 'none';
            window.addEventListener('load', () => {
                setTimeout(() => {
                    loaderContainer.classList.add('hidden');
                    mainContainer.style.display = 'block';
                }, 800);
            });
    
            cookie = document.getElementById('cookie')
            showcookie = document.getElementById('show-cookie')
    
            if(cookie != undefined) {
                cookie.addEventListener('click' , () => {
                    showcookie.style.display = 'none'
                    fetch("{{ route('accept.cookie') }}")
                })
            }
        </script>
    
    </body>
    @livewireScripts
    @yield('js')
    @stack('script')
</html>
