@extends('layouts.home')
@section('title')
    Sewa Kendaraan - 
@endsection
@section('content')
    <x-dialog z-index="z-50" blur="md" align="center" />
    <section class="w-full max-w-6xl h-[80px] flex flex-col justify-center">
        <div class="md:block w-full flex lg:w-2/3 mx-auto"> 
            <div class="border-gray-200 md:px-0 md:px-4 px-2">
                <x-car-rental :date="$date" :person="$person"/>
            </div>
        </div>
    </section>
    @if($cars != null)
    <div class="w-full max-w-6xl mx-auto md:pt-2 md:mt-6 mt-6 md:px-6 px-2">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @foreach($cars as $car)
                <livewire:car-item :car="$car" :date="$date"/>
            @endforeach
            </div>
    </div>
    <div class="max-w-5xl mx-auto px-1">
        {{$cars->withQueryString()->links()}}
    </div>
    @endif
    <div class="h-24 md:h-20"></div>
@endsection
