@extends('layouts.home')

@section('content')
    <!-- Forgot Password -->
    <div class="w-full mx-auto max-w-7xl px-2 py-10 h-[400px]">
        <div class="mx-auto max-w-sm p-6 bg-white border border-b-0 border-gray-200 rounded-t-lg shadow">
            <form method="POST" action="{{ route('customer.forgot-password.store') }}">
                @csrf
                <div class="mb-6">
                    <div class="text-1xl font-extrabold text-center mb-2">Ubah Kata Sandi</div>
                    <div class="text-md md:text-sm text-xs text-gray-500 text-center">
                        Silakan masukan email Anda yang sudah terdaftar
                    </div>
                </div>

                @if (session()->has('message'))
                    <x-alert type="{{ session()->get('message.type') }}" message="{{ session()->get('message.message') }}" />
                @endif
                <div class="mb-5 relative z-0 group">
                    <input type="email" id="email" class="bg-gray-50 block p-2 w-full text-sm text-gray-900 bg-transparent border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer rounded-lg @error('email') border-red-500 @enderror" placeholder="" required name="email" value="{{ old('email') }}">
                    <label for="email" class="peer-focus:font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-8 translate-x-0 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:-translate-y-1 peer-focus:scale-75 peer-focus:-translate-y-8 peer-focus:translate-x-3 peer-placeholder-shown:translate-x-3">Email</label>
                    @error('email')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-500"><span class="font-medium">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit"
                    class="text-white bg-custom-yellow hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full px-5 py-2.5 text-center">Kirim</button>
            </form>
        </div>
       
    </div>
@endsection
