@extends('layouts.home')
<style>
    #header, #footer {
    display: none;
}
</style>
@section('title')
    Custom Trip - 
@endsection
@section('content')
<header>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-4 -mx-4 sm:-mx-6 lg:-mx-8 lg:z-40">
            <div class="flex items-center px-4">
                <a href="{{ route('home.index') }}" class="inline-flex items-center -ml-1 w-8 h-8 rounded-full bg-white flex place-items-center place-content-center hover:bg-custom-yellow bg-opacity-10 active:bg-neutral-light2 focus:outline-none focus:border-neutral-light1 focus:ring focus:ring-bg-neutral-light1 transition">
                    <svg class="mr-0.5" width="7" height="12" viewBox="0 0 7 12" fill="black" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6.26765 11.793C5.96773 12.0787 5.49299 12.0672 5.2073 11.7672L0.205966 6.51678C-0.0699574 6.22711 -0.0699574 5.77187 0.205966 5.4822L5.2073 0.231735C5.49299 -0.0681872 5.96773 -0.0797238 6.26765 0.205968C6.56757 0.491659 6.57911 0.966392 6.29342 1.26631L1.78483 5.99949L6.29342 10.7327C6.57911 11.0326 6.56757 11.5073 6.26765 11.793Z" fill="#001E2B">
                            </path>
                    </svg>
                </a>
                <div class="ml-2 text-base font-semibold">Reservasi Tour</div>
            </div>
        </div>
    </div>
</header>
<div class="w-full m-auto max-w-7xl px-2 md:py-10 py-8 flex flex-col md:flex-row justify-center items-center">
    <div class="p-1 bg-white rounded-lg mr-0 md-mr-8 md:m-auto">
        <img src="{{ asset('images/imgcustom.svg') }}" loading="lazy" alt="" class="w-60 lg:w-96 h-30 lg:h-60">
    </div>
    <div class="max-w-md mx-auto bg-white p-4">
        <h1 class="text-2xl font-bold mb-6 text-center">Pemesanan Custom Tour</h1>
        @if(session('status'))
            <div class="bg-green-500 text-white p-4 rounded mb-4">
                {{ session('status') }}
            </div>
        @endif
        <form id="tourBookingForm" action="{{ route('tour-booking.submit') }}" method="POST">
            @csrf
            <div class="mb-1">
                <label for="tour_type" class="block text-gray-700 text-sm">Jenis Tour :</label>
                <select name="tour_type" id="tour_type" class="text-sm lg:text-md w-full border-gray-300 rounded-lg p-1 pl-2">
                    <option value="" selected disabled>Pilih Jenis Tour</option>
                    <option value="study_tour">Study Tour</option>
                    <option value="company_gathering">Company Gathering</option>
                    <option value="group_tour">Group Tour</option>
                    <option value="family_tour">Family Tour</option>
                </select>
            </div>            
            <div class="mb-1">
                <label for="name" class="block text-gray-700 text-sm">Nama :</label>
                <input type="text" name="name" id="name" class="text-sm lg:text-md w-full border-gray-300 rounded-lg p-1 pl-2">
            </div>
            <div class="mb-1">
                <label for="phone" class="block text-gray-700 text-sm">Nomor HP :</label>
                <input type="text" name="phone" id="phone" pattern="^[0-9\s\-\+\(\)]*$" class="text-sm lg:text-md w-full border-gray-300 rounded-lg p-1 pl-2">
            </div>
            <div class="mb-1">
                <label for="email" class="block text-gray-700 text-sm">Email :</label>
                <input type="email" name="email" id="email" class="text-sm lg:text-md w-full border-gray-300 rounded-lg p-1 pl-2">
            </div>
            <div class="mb-1">
                <label for="participants" class="block text-gray-700 text-sm">Jumlah Peserta :</label>
                <input type="number" name="participants" id="participants" class="text-sm lg:text-md w-full border-gray-300 rounded-lg p-1 pl-2">
            </div>
            <div class="mb-1">
                <label for="meeting_point" class="block text-gray-700 text-sm">Meeting Point (Alamat Jemputan) :</label>
                <input type="text" name="meeting_point" id="meeting_point" class="text-sm lg:text-md w-full border-gray-300 rounded-lg p-1 pl-2">
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-2 gap-2">
            <div class="mb-2">
                <label for="date" class="block text-gray-700 text-sm">Tanggal Keberangkatan :</label>
                <input type="date" name="date" id="date" class="text-sm lg:text-md w-full border-gray-300 rounded-lg p-1 pl-2">
            </div>
            <div class="mb-4">
                <label for="days" class="block text-gray-700 text-sm">Jumlah Hari :</label>
                <input type="number" name="days" id="days" class="text-sm lg:text-md w-full border-gray-300 rounded-lg p-1 pl-2">
            </div>
            </div>
            <div class="mb-4">
                <small class="block text-gray-500 mb-2">
                    <span class="text-red-500">*</span>
                    Pengajuan anda akan dikirim ke email Putera Wahyu dan diproses oleh admin. Jadi pastikan data sesuai.</small>
            </div>
            <div class="">
            <button type="button" onclick="validateForm()" class="text-white bg-custom-yellow hover:bg-custom-hover font-semibold px-5 py-2 rounded-lg text-md w-full">Kirim</button>
            </div>
        </form>
    </div>
    <script>
        document.getElementById('phone').addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9\s\-\+\(\)]/g, '');
        });

        function validateForm() {
            const form = document.getElementById('tourBookingForm');
            const inputs = form.querySelectorAll('input, textarea');
            let isValid = true;
            inputs.forEach(input => {
                if (input.value === '') {
                    isValid = false;
                }
            });

            if (!isValid) {
                alert('Harap lengkapi Form pengajuan custom tour terlebih dahulu, terima kasih.');
                return;
            }

            if (confirm('Sudah sesuai dengan data yang diperlukan?')) {
                form.submit();
            }
        }
    </script>
</div>
@endsection
