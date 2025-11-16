@extends('layouts.home')
@section('title')
    Paket Tour - 
@endsection
@section('content')

<section class="w-full max-w-7xl py-2 md:pt-5 md:px-10 px-1 md:ml-[6%] ml-[0%] mb-2 md:mt-auto mt-1 z-[100] flex md:flex-row flex-col">
        <form action="{{ route('tour-packages.filtering') }}" id="search-form" method="GET" class=" md:w-[600px] w-full flex items-center md:p-3 p-1 md:space-x-4 space-x-2 rounded-md transform transition duration-500">
            <div class="flex w-full rounded-md h-10 relative">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="w-4 h-4 opacity-50 fill-current" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2a7.181 7.181 0 0 1 7 7.333v.05c0 1.35-.37 2.675-1.069 3.83l-.731 1.02-5.2 7.238-5.2-7.233-.731-1.024A7.382 7.382 0 0 1 5 9.387v-.054A7.181 7.181 0 0 1 12 2zm0-2a9.171 9.171 0 0 0-9 9.333v.053a9.4 9.4 0 0 0 1.4 4.934l.773 1.08 5.8 8.067a1.259 1.259 0 0 0 2.057 0l5.8-8.067.77-1.08A9.4 9.4 0 0 0 21 9.387v-.054A9.171 9.171 0 0 0 12 0z"></path>
                        <path d="M12 14a5 5 0 1 1 0-10 5 5 0 0 1 0 10zm0-8a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"></path>
                    </svg>
                </div>
                <input type="text" id="name" name="name" autocomplete="off" class="bg-gray-50 border border-gray-300 text-gray-900 md:text-sm text-xs rounded-md focus:ring-transparent block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-transparent dark:focus:border-transparent" placeholder="Cari destinasi keinginan anda..." value="{{ request('name') }}" >
            </div>
            
            <button type="submit" class="bg-custom-yellow h-10 w-[20%] text-white font-semibold rounded-md lg:text-md md:text-sm text-xs  hover:shadow-md transition duration-3000 cursor-pointer hover:scale-100">
                <span>Cari</span>
            </button>
        </form>   
        
        <div class="flex flex-row gap-x-1 px-1 md:mt-0 mt-2">
            <form id="filter-form" action="{{ route('tour-packages.index') }}" method="GET" class="flex gap-2" >  
                <div class="my-auto bg-white border-2 rounded-full shadow-sm md:px-3 px-1 flex z-30 md:h-[2.4rem] h-[2rem]">
                    @csrf
                    <div class="flex flex-row my-auto items-center ">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="#25314C" xmlns="http://www.w3.org/2000/svg"><path d="M18.5 2.5h-13a2 2 0 0 0-2 2v2.257a1.99 1.99 0 0 0 .586 1.415l5.121 5.121A.993.993 0 0 1 9.5 14v4a.5.5 0 0 0 .2.4l4 3a.5.5 0 0 0 .3.1.5.5 0 0 0 .5-.5v-7a.993.993 0 0 1 .293-.707l5.121-5.121a1.99 1.99 0 0 0 .586-1.415V4.5a2 2 0 0 0-2-2Zm1 4.257a1 1 0 0 1-.293.708l-5.121 5.121A1.986 1.986 0 0 0 13.5 14v6l-3-2.25V14a1.986 1.986 0 0 0-.586-1.414L4.793 7.465a1 1 0 0 1-.293-.708V4.5a1 1 0 0 1 1-1h13a1 1 0 0 1 1 1Z"></path></svg>
                        <select id="price_filter" name="price_filter" class="cursor-pointer line-clamp-1 rounded-full leading-tight text-gray-500 md:text-sm text-[10px] focus:border-transparent border-none focus:ring-transparent bg-transparent" onchange="submitForm()">
                            <option {{$price_filter == "all" ? "selected" : ""}} value="">Relevansi Harga</option>
                            <option {{$price_filter == "0" ? "selected" : ""}} value="0">Harga tertinggi</option>
                            <option {{$price_filter == "1" ? "selected" : ""}} value="1">Harga termurah</option>
                            <option {{$price_filter == "2" ? "selected" : ""}} value="2">Harga diskon</option>
                        </select>
                    </div>
                </div>
                <div class="my-auto bg-white border-2 rounded-full shadow-sm md:px-3 px-1 flex z-30 md:h-[2.4rem] h-[2rem]">
                    <div class="flex flex-row my-auto items-center">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="#25314C" xmlns="http://www.w3.org/2000/svg"><path d="M12 9a3 3 0 1 0 3 3 3 3 0 0 0-3-3Zm0 5a2 2 0 1 1 2-2 2 2 0 0 1-2 2Zm9-2.5h-1.525A7.5 7.5 0 0 0 12.5 4.525V3a.5.5 0 0 0-1 0v1.525A7.5 7.5 0 0 0 4.525 11.5H3a.5.5 0 0 0 0 1h1.525a7.5 7.5 0 0 0 6.975 6.975V21a.5.5 0 0 0 1 0v-1.525a7.5 7.5 0 0 0 6.975-6.975H21a.5.5 0 0 0 0-1Zm-9 7a6.5 6.5 0 1 1 6.5-6.5 6.508 6.508 0 0 1-6.5 6.5Z"></path></svg>
                        <select name="city_filter" class="cursor-pointer leading-tight text-gray-500 md:text-sm text-[10px] focus:border-transparent border-none focus:ring-transparent bg-transparent" onchange="submitForm()">
                            <option {{$city_filter == "" ? "selected" : ""}} value="">Kota/Kabupaten</option>
                            @foreach ($cities as $city)
                                <option  {{$city_filter == $city ? "selected" : ""}} value="{{ $city }}">{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                @if($price_filter != "" || $city_filter != "")
                <div class="flex my-auto bg-gray-200 hover:bg-gray-300 border-2 rounded-full shadow-sm">
                    <a href="{{route('tour-packages.index')}}"><div class="md:block m-auto hidden md:flex flex-col justify-center items-center text-center h-[2rem] w-[40px]">
                       <p class="md:m-auto leading-tight text-gray-500 md:text-sm text-[10px] focus:border-transparent border-none focus:ring-transparent bg-transparent">X</p>
                    </div></a>
                    <a href="{{route('tour-packages.index')}}"> <div class="md:hidden block flex flex-col justify-center items-center h-[2rem] w-[30px]">
                       <p class="leading-tight text-gray-500 md:text-sm text-[10px] focus:border-transparent border-none focus:ring-transparent bg-transparent">X</p>
                    </div></a>
                </div>
                @endif
            </form>
        </div>

</section>
<div id="name-suggestions" class="absolute rounded-lg bg-orange-300 z-0 cursor-pointer px-4 py-2 md:mt-[-1.9%] mt-[-12%] md:ml-[12%] ml-[3%] line-clamp-1 shadow-sm md:w-auto w-[22rem] md:text-sm text-xs" style="display: none;"></div>
    
<section class="w-full mx-auto max-w-7xl md:py-5 px-1 min-h-screen">
        @if ($resultsFound)
        @foreach($packages as $index => $package)
        @endforeach
        @else
            <div class="no-match-found mt-4 md:px-4 px-[10%] h-screen">
                <p class="flex items-center text-sm font-work-sans" id="no_result_message">
                    <svg class="w-4 h-4 mr-1" viewBox="0 0 17 17">
                        <path d="M8.5 0c-4.687 0-8.5 3.813-8.5 8.5s3.813 8.5 8.5 8.5 8.5-3.813 8.5-8.5-3.813-8.5-8.5-8.5zM8.5 16c-4.136 0-7.5-3.364-7.5-7.5s3.364-7.5 7.5-7.5 7.5 3.364 7.5 7.5-3.364 7.5-7.5 7.5zM9 12.369h0.979v1h-2.958v-1h0.979v-4.42h-0.946v-1h1.946v5.42zM7.185 4.986c0-0.545 0.441-0.986 0.986-0.986s0.985 0.441 0.985 0.986c0 0.543-0.44 0.984-0.985 0.984s-0.986-0.441-0.986-0.984z" fill="#000000"></path>
                    </svg>
                    Kami belum menemukan destinasi yang sesuai dengan kriteria Anda
                </p>
            </div>
        @endif
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 py-2 md:px-4 px-1">
            @foreach($packages as $index => $package)
            <div class="hover:-translate-y-2 ease-in duration-150 shadow-md bg-white rounded-md mb-2 card-tour relative">
                <a href="{{ route('tour-packages.show', $package) }}" class="w-full">
                <img class="lg:h-[24vh] md:h-[20vh] min-h-[18vh] w-full object-cover rounded-t-md" src="{{ asset($package->cover_image) }}" loading="lazy" alt="" >
                </a>
                <div class="md:p-4 p-3">
                    <h4 class="text-black lg:text-md md:text-sm text-xs font-bold uppercase mb-1 line-clamp-1">{{ $package->name }}</h4>
                    <div class="category flex flex-row lg:mb-4 md:mb-4 mb-2">
                        <div class="flex flex-row">
                            <svg class="my-auto mr-1 text-yellow-600 lg:w-[12px] md:w-[10px] w-[10px]" viewBox="0 0 24 24">
                            <path d="M12 2a7.181 7.181 0 0 1 7 7.333v.05c0 1.35-.37 2.675-1.069 3.83l-.731 1.02-5.2 7.238-5.2-7.233-.731-1.024A7.382 7.382 0 0 1 5 9.387v-.054A7.181 7.181 0 0 1 12 2zm0-2a9.171 9.171 0 0 0-9 9.333v.053a9.4 9.4 0 0 0 1.4 4.934l.773 1.08 5.8 8.067a1.259 1.259 0 0 0 2.057 0l5.8-8.067.77-1.08A9.4 9.4 0 0 0 21 9.387v-.054A9.171 9.171 0 0 0 12 0z"></path>
                            <path d="M12 14a5 5 0 1 1 0-10 5 5 0 0 1 0 10zm0-8a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"></path>
                            </svg>
                            <p class="destinasi lg:text-md md:text-xs text-[10px] mb-0">{{ $package->location_package }}</p>
                        </div>
                        <div class="ml-5 flex flex-row lg:mx-2 md:mx-2">
                                <svg class="my-auto mr-1 lg:w-[12px] md:w-[10px] w-[10px] text-custom-yellow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g id="_01_align_center" data-name="01 align center"><path d="M21,2H18V0H16V2H8V0H6V2H3A3,3,0,0,0,0,5V24H24V5A3,3,0,0,0,21,2ZM2,5A1,1,0,0,1,3,4H21a1,1,0,0,1,1,1V8H2ZM2,22V10H22V22Z"/><rect x="15" y="13" width="2" height="2"/><rect x="11" y="13" width="2" height="2"/><rect x="7" y="13" width="2" height="2"/><rect x="15" y="17" width="2" height="2"/><rect x="11" y="17" width="2" height="2"/><rect x="7" y="17" width="2" height="2"/></g></svg>
                                <p class="agenda lg:text-md md:text-xs text-[10px]">{{ $package->day }} Hari</p>
                        </div>
                    </div>
                    <div class="lg:mt-0 md:mt-0 mt-4">
                        <div class="flex lg:flex-col flex-col text-[1em] leading-tight">
                        <div class="flex flex-row justify-between items-center"> 
                            <div class="my-auto">
                                @if($package->diskon != 0)
                                <span class="md:text-xs text-[10px] text-gray-500 leading-tight text-right"><strike>Rp{{ number_format($package->price, '0', ',', '.') }}</strike></span>
                                @endif
                                @if($package->diskon != 0)
                                <span class="md:text-sm text-[10px] text-custom-yellow rounded-md p-1 leading-none font-bold">{{ number_format($package->diskon, '0', ',', '.') }}%</span>
                                @else
                                <p class="md:text-xs text-[10px]">Mulai dari</p>
                                @endif  
                                <p class="lg:mb-1 md:mb-1 mb-0 text-primary md:text-sm text-xs leading-none font-bold">Rp{{ number_format($package->total_harga, '0', ',', '.') }}</p>
   
                            </div>
                            <div class="">
                                <a href="{{ route('tour-packages.show', $package) }}"> <button class="bg-custom-yellow lg:px-5 md:px-5 px-3 md:py-2 py-2 border border-1 rounded-full w-full hover:bg-yellow-500 text-white font-semibold transition-colors duration-200 md:text-xs text-[8px]">Lihat Tour</button></a>
                            </div>
                        </div> 
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
      document.getElementById('search-form').addEventListener('submit', function(event) {
        var searchInput = document.getElementById('name').value.trim();
        if (!searchInput) {
            event.preventDefault(); // Prevent form submission
            alert("Silakan masukkan destinasi yang akan dicari.");
        }
    });
    const titleInput = document.getElementById('name');
    const suggestionsContainer = document.getElementById('name-suggestions');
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


        const priceFilter = document.getElementById('price_filter');

        // Fungsi untuk mengirimkan formulir secara otomatis saat opsi dropdown dipilih
        function submitForm() {
            document.getElementById('filter-form').submit();
        }

        // Panggil fungsi submitForm saat opsi dropdown dipilih
        priceFilter.addEventListener('change', submitForm);

        // Fungsi untuk membersihkan opsi pencarian jika "Semua" dipilih
        function clearSearch() {
            window.location.href = "{{ route('tour-packages.index') }}";
        }
        document.addEventListener("DOMContentLoaded", function() {
            // Menangani perubahan pada dropdown
            document.querySelector('select[name="city_filter"]').addEventListener('change', function () {
                // Ambil nilai yang dipilih
                var selectedCity = this.value;

                // Set nilai input hidden dengan nama "city_filter"
                var cityInput = document.querySelector('input[name="city_filter"]');
                if (cityInput) {
                    cityInput.value = selectedCity;
                }

                // Submit form secara otomatis
                var filterForm = document.querySelector('#filterFormcity');
                if (filterForm) {
                    filterForm.submit();
                }
            });
        });

</script>

    
@endsection
