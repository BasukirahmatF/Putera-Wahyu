<div id="header" class="sticky top-0 z-40 shadow bg-white">
    <div class="flex flex-row border-b-2 border-gray-100 pt-2 pb-2 px-2 lg:px-10 md:px-10 px-4 h-[10vh]">
        <div class="flex flex-row max-w-7xl mx-auto w-full justify-between items-center ">
            <a href="{{ route('home.index') }}" class="flex items-center md:w-1/5 w-full h-full py-1">
                <img src="{{ asset($setting->getValue('G_SITE_LOGO')) }}" class="object-contain lg:w-40 md:w-40 w-30 h-full" alt="company logo" />
            </a>
            {{-- <form action="{{ route('tour-packages.filtering') }}" method="GET" class="search-tour w-[30%] mx-auto md:block hidden flex mx-auto">
                <div for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Cari</div>
                    <div class="relative w-full">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 opacity-50 fill-current" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                    <path d="M12 2a7.181 7.181 0 0 1 7 7.333v.05c0 1.35-.37 2.675-1.069 3.83l-.731 1.02-5.2 7.238-5.2-7.233-.731-1.024A7.382 7.382 0 0 1 5 9.387v-.054A7.181 7.181 0 0 1 12 2zm0-2a9.171 9.171 0 0 0-9 9.333v.053a9.4 9.4 0 0 0 1.4 4.934l.773 1.08 5.8 8.067a1.259 1.259 0 0 0 2.057 0l5.8-8.067.77-1.08A9.4 9.4 0 0 0 21 9.387v-.054A9.171 9.171 0 0 0 12 0z"></path>
                                    <path d="M12 14a5 5 0 1 1 0-10 5 5 0 0 1 0 10zm0-8a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"></path>
                                </svg>
                        </div>
                            <input type="text" id="title" name="title"  class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-custom-yellow focus:border-custom-yellow dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Telusuri destinasi pilihanmu..." value="{{ request('title') }}" required />
                                <button type="submit" class="text-white absolute end-0 bottom-0 h-full p-2.5 text-sm font-medium  focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                    <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                        <path class="stroke-custom-yellow" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                    </svg>
                                    <span class="sr-only">Cari</span>
                                </button>
                        <div id="title-suggestions" class="absolute cursor-pointer rounded-lg bg-white p-4 top-2/3 left-[28%] transform -translate-x-1/2 line-clamp-1 shadow-sm md:w-auto w-[22rem] md:text-md text-sm" style="display: none;"></div>
                    </div>
            </form> --}}
            <div class="menu-container flex-row gap-2 items-center px-2 overflow-auto">
                <div class="flex flex-row max-w-7xl mx-auto w-full items-center font-bold space-x-4">
                    <a href="{{ route('home.index') }}"
                        class="hover:text-custom-yellow my-1 px-1 hover:border-b-2 hover:border-custom-yellow cursor-pointer text-sm text-gray-900 focus:outline-none bg-white focus:z-10 dark:bg-gray-800 dark:text-gray-400 dark:hover:text-white">
                        Home
                    </a>
                    <a href="{{ route('tour-packages.index') }}"
                        class="hover:text-custom-yellow my-1 px-1 hover:border-b-2 hover:border-custom-yellow cursor-pointer text-sm text-gray-900 focus:outline-none bg-white focus:z-10 dark:bg-gray-800 dark:text-gray-400 dark:hover:text-white">
                        Paket Tour
                    </a>
                    <a href="{{ route('car.index') }}"
                        class="hover:text-custom-yellow my-1 px-1 hover:border-b-2 hover:border-custom-yellow cursor-pointer text-sm text-gray-900 focus:outline-none bg-white focus:z-10 dark:bg-gray-800 dark:text-gray-400 dark:hover:text-white">
                        Sewa Kendaraan
                    </a>
                    <a href="{{ route('tour-booking') }}"
                    class="hover:text-custom-yellow my-1 px-1 hover:border-b-2 hover:border-custom-yellow cursor-pointer text-sm text-gray-900 focus:outline-none bg-white focus:z-10 dark:bg-gray-800 dark:text-gray-400 dark:hover:text-white">
                        Reservasi Custom
                    </a>
                </div>
            </div>
            <div class="lang-container flex-row gap-1 items-center">
                <div>
                </div>
                @if (auth()->check())
                <div class="w-1/6 mr-4">
                    <a href="{{ route('customer.cart') }}"
                        class="absolute">
                        <livewire:cart-icon />
                    </a>
                </div>
                    <button id="dropdownUser" data-dropdown-toggle="dropdownuser"
                        class="text-black font-light rounded-full text-sm px-2 gap-x-2 py-1 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-custom-yellow dark:focus:ring-blue-800"
                        type="button"> 
                        <div class="bg-custom-secondary p-2 rounded-full">
                            <img class="w-4 h-4" src="{{ asset('images/icon-user.png') }}" alt="">
                        </div>
                        {{ auth()->user()->name }} 
                        <svg class="w-4 h-4" aria-hidden="true"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>

                    <div id="dropdownuser"
                        class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44 dark:bg-gray-700">
                        <ul class="py-2 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownUser">
                            <li>
                                <a href="{{ route('customer.profile') }}"
                                    class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Profil Akun</a>
                            </li>                           
                            <li>
                                <a href="{{ route('customer.orders') }}"
                                    class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Pesananku</a>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('customer.logout') }}" id='form-logout-1'>
                                    @csrf
                                    <input type="hidden" name="">
                                    <a href="#" onclick="document.getElementById('form-logout-1').submit()"
                                        type="submit"
                                        class="block px-4 py-2 hover:bg-gray-100">Keluar</a>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                 <div class="flex gap-1 px-4">
                    <a href="{{ route('customer.login') }}" class="hover:text-custom-yellow bg-custom-yellow text-white hover:bg-custom-yellow hover:bg-opacity-10 focus:outline-none font-medium rounded-full text-sm px-5 py-2 text-center dark:bg-blue-600">
                        Masuk</a>
                 </div>
                @endif
            </div>

            <div class="space-y-2 my-auto md:hidden flex-none flex flex-row">
                @auth     
                        <livewire:cart-icon />
                @endauth     
                <div class="focus:gray-400" data-drawer-target="drawer-navigation"
                    data-drawer-show="drawer-navigation" aria-controls="drawer-navigation">
                    <svg width="38" height="38" viewBox="0 0 24 24" class="fill-custom-primary" xmlns="http://www.w3.org/2000/svg"><g><circle cx="12" cy="12" r="10" class="fill-custom-yellow"></circle><path d="M16 9.75H8a.75.75 0 0 1 0-1.5h8a.75.75 0 0 1 0 1.5Zm.75 2.25a.75.75 0 0 0-.75-.75H8a.75.75 0 0 0 0 1.5h8a.75.75 0 0 0 .75-.75Zm0 3a.75.75 0 0 0-.75-.75H8a.75.75 0 0 0 0 1.5h8a.75.75 0 0 0 .75-.75Z"></path></g></svg>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="drawer-navigation"
    class="fixed top-0 left-0 z-50 h-screen p-4 overflow-y-auto transition-transform -translate-x-full bg-white w-full dark:bg-gray-800"
    tabindex="-1" aria-labelledby="drawer-navigation-label">
    <button type="button" data-drawer-hide="drawer-navigation" aria-controls="drawer-navigation"
        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 absolute top-2.5 right-2.5 inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
            xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd"
                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                clip-rule="evenodd"></path>
        </svg>
        <span class="sr-only">_</span>
    </button>
    <div class="py-4 overflow-y-auto mt-6">
         <ul>
            <li>
                <a href="{{ route('home.index') }}"
                    class="flex items-center py-4 px-2 text-base justify-between font-medium text-gray-900 rounded-lg hover:bg-gray-100">
                    <span class="ml-3 flex gap-4 text-custom-yellow"><svg class="my-auto fill-custom-yellow" width="20" height="20" viewBox="0 0 24 24"  xmlns="http://www.w3.org/2000/svg"><path d="M18 21h-3.2a.3.3 0 0 1-.3-.3v-4.2A2.5 2.5 0 0 0 12 14a2.5 2.5 0 0 0-2.5 2.5v4.2a.3.3 0 0 1-.3.3H6a2.652 2.652 0 0 1-3-3v-6.349c0-2 .523-2.3 1.43-3.065l5.964-5a2.5 2.5 0 0 1 3.212 0l5.964 5c.907.76 1.43 1.066 1.43 3.065V18a2.652 2.652 0 0 1-3 3Z"></path></svg>
                        Home</span>
                    <svg class="fill-custom-yellow" width="16" height="16" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M9 20a1 1 0 0 1-.707-1.707L14.586 12 8.293 5.707a1 1 0 0 1 1.414-1.414l7 7a1 1 0 0 1 0 1.414l-7 7A1 1 0 0 1 9 20Z"></path></svg>
                </a>
            </li>
            <li>
                <a href="{{ route('tour-packages.index') }}"
                    class="flex items-center py-4 px-2 text-base justify-between font-medium text-gray-900 rounded-lg hover:bg-gray-100">
                    <span class="ml-3 flex gap-4 text-custom-yellow">
                        <svg class="my-auto fill-custom-yellow" width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M14.85 5.508v14.9a.3.3 0 0 1-.4.281l-5.1-1.915a.3.3 0 0 1-.2-.281v-14.9a.3.3 0 0 1 .4-.281l5.1 1.915a.3.3 0 0 1 .2.281ZM7.215 3.469 4.1 5.035A2 2 0 0 0 3 6.82V19.5a1 1 0 0 0 1.45.9l3.035-1.527a.3.3 0 0 0 .165-.268V3.737a.3.3 0 0 0-.435-.268ZM19.55 3.6l-3.035 1.527a.3.3 0 0 0-.165.268v14.868a.3.3 0 0 0 .435.268l3.105-1.561a2.015 2.015 0 0 0 1.11-1.8V4.5a1 1 0 0 0-1.45-.9Z"></path></svg>
                        Paket Tour</span>
                    <svg class="fill-custom-yellow" width="16" height="16" viewBox="0 0 24 24" fill="#25314C" xmlns="http://www.w3.org/2000/svg"><path d="M9 20a1 1 0 0 1-.707-1.707L14.586 12 8.293 5.707a1 1 0 0 1 1.414-1.414l7 7a1 1 0 0 1 0 1.414l-7 7A1 1 0 0 1 9 20Z"></path></svg>
                </a>
            </li>
            <li>
                <a href="{{ route('car.index') }}"
                    class="flex items-center py-4 px-2 text-base justify-between font-medium text-gray-900 rounded-lg hover:bg-gray-100">
                    <span class="ml-3 flex gap-4 text-custom-yellow">
                        <svg class="my-auto fill-custom-yellow" width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M9.75 3a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 0 1.5h-3A.75.75 0 0 1 9.75 3ZM21 9.75h-1.04l.12.96c.39.15.67.37.84.57.46.51.65 1.24.55 2.03l-.39 3.12c-.14 1.13-.5 2.38-1.83 2.86V21c0 .41-.34.75-.75.75s-.75-.34-.75-.75v-1.5H6.25V21c0 .41-.34.75-.75.75s-.75-.34-.75-.75v-1.71c-1.33-.48-1.69-1.73-1.83-2.86l-.39-3.12c-.1-.79.09-1.52.55-2.03.17-.2.45-.42.84-.57l.12-.96H3c-.41 0-.75-.34-.75-.75s.34-.75.75-.75h1.23l.11-.84c.24-1.49.52-3.16 3.7-3.16h7.92c3.18 0 3.46 1.67 3.7 3.14l.11.86H21c.41 0 .75.34.75.75s-.34.75-.75.75ZM7.25 15a.75.75 0 1 0-1.499 0 .75.75 0 0 0 1.499 0Zm8 0c0-.41-.34-.75-.75-.75h-5c-.41 0-.75.34-.75.75s.34.75.75.75h5c.41 0 .75-.34.75-.75Zm3 0c0-.2-.08-.39-.22-.53a.774.774 0 0 0-1.06 0 .75.75 0 1 0 1.28.53Zm.3-4.5-.37-2.89c-.23-1.39-.31-1.86-2.22-1.86H8.04c-1.91 0-1.99.47-2.22 1.88l-.37 2.87h13.1Z"></path></svg>
                        Sewa Kendaraan</span>
                    <svg class="fill-custom-yellow" width="16" height="16" viewBox="0 0 24 24" fill="#25314C" xmlns="http://www.w3.org/2000/svg"><path d="M9 20a1 1 0 0 1-.707-1.707L14.586 12 8.293 5.707a1 1 0 0 1 1.414-1.414l7 7a1 1 0 0 1 0 1.414l-7 7A1 1 0 0 1 9 20Z"></path></svg>

                </a>
            </li>
            <li>
                @guest
                    <div class="grid grid-cols-1 gap-1 px-4 mt-2">
                        <a href="{{ route('customer.login') }}"
                            class="flex items-center py-2 bg-custom-yellow px-2 text-base font-normal text-gray-900 rounded-lg hover:bg-custom-blue border-2 ">
                            <span class="flex gap-4 text-white mx-auto">
                                <svg  class="my-auto fill-white" width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M21 6v12a2.652 2.652 0 0 1-3 3h-6a2.652 2.652 0 0 1-3-3v-5.25h5.189l-1.719 1.72a.75.75 0 1 0 1.06 1.06l3-3a.771.771 0 0 0 .162-.244.751.751 0 0 0 0-.574.771.771 0 0 0-.162-.244l-3-3a.75.75 0 0 0-1.06 1.06l1.719 1.72H9V6a2.652 2.652 0 0 1 3-3h6a2.652 2.652 0 0 1 3 3ZM3 11.25a.75.75 0 0 0 0 1.5h6v-1.5Z"></path></svg>
                                Masuk</span>
                        </a>
                    </div>
                @endguest
                @auth
                <li>
                    <a href="{{ route('customer.profile') }}"
                        class="flex items-center py-4 px-2 text-base justify-between font-medium text-gray-900 rounded-lg hover:bg-gray-100">
                        <span class="ml-3 flex gap-4 text-custom-yellow">
                            <svg class="my-auto fill-custom-yellow" width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M8.009 6.5a4 4 0 1 1 4 4 4 4 0 0 1-4-4Zm5.991 6h-4c-4.06 0-5.5 2.973-5.5 5.519V21a.5.5 0 0 0 .5.5h14a.5.5 0 0 0 .5-.5v-2.981c0-2.546-1.44-5.519-5.5-5.519Z"></path></svg>
                            Akun</span>
                        <svg class="fill-custom-yellow" width="16" height="16" viewBox="0 0 24 24" fill="#25314C" xmlns="http://www.w3.org/2000/svg"><path d="M9 20a1 1 0 0 1-.707-1.707L14.586 12 8.293 5.707a1 1 0 0 1 1.414-1.414l7 7a1 1 0 0 1 0 1.414l-7 7A1 1 0 0 1 9 20Z"></path></svg>
    
                    </a>
                </li>
                    <li>
                        <form method="POST" action="{{ route('customer.logout') }}" id='form-logout-2' class=" items-center">
                            @csrf
                            <input type="hidden" name="">
                            <a href="#" onclick="document.getElementById('form-logout-2').submit()"
                                type="submit"
                                class="block px-4 py-2 text-white hover:bg-custom-blue ml-1 flex gap-4 justify-center bg-custom-yellow rounded-lg">
                                <svg class="my-auto fill-white" width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M8 12.75h7V18a2.652 2.652 0 0 1-3 3H6a2.652 2.652 0 0 1-3-3V6a2.652 2.652 0 0 1 3-3h6a2.652 2.652 0 0 1 3 3v5.25H8a.75.75 0 0 0 0 1.5Zm13.692-1.037a.771.771 0 0 0-.162-.244l-3-3a.75.75 0 0 0-1.06 1.06l1.719 1.72H15v1.5h4.189L17.47 14.47a.75.75 0 1 0 1.06 1.06l3-3a.771.771 0 0 0 .162-.244.751.751 0 0 0 0-.573Z"></path></svg>
                                Keluar</a>
                        </form>
                    </li>
                @endauth
            </li>
        </ul>
    </div>
</div>
