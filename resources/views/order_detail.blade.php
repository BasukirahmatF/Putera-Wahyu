@extends('layouts.home')
<style>
    #header, #footer {
        display: none;
    }
</style>
@section('title')
    Detail Pesanan - 
@endsection
@section('content')
<div class="w-full mx-auto max-w-7xl px-0 md:px-2 py-5 min-h-screen">
    <div class="mx-0 md:mx-auto p-0 md:p-6 flex flex-col rounded-md w-full px-0 md:px-1 md:w-3/4">
        <div class="flex flex-row mb-2 pb-2 justify-center border-b-2 mx-auto w-full items-center">
            <div class="">
                <img src="{{ asset($setting->getValue('G_SITE_LOGO')) }}" class="md:h-20 h-20 object-fit" alt="company logo" />
            </div>
            <div class="font-medium text-2xl text-center mb-5">
                - Verifikasi Pesanan 
            </div>
        </div>
        <div class="w-full flex flex-col md:flex-row md:w-full border-2 rounded-md bg-custom-yellow">
            <div class="w-2/4 mx-auto md:w-full">
                <div class="flex flex-col">
                    <div class="flex flex-row justify-between px-4 py-2">
                        <div class="flex mb-1">
                            <p class="font-light text-sm p-1">Kode pemesanan : </p>
                            <p class="bg-custom-secondary font-light text-sm px-1 py-1 w-auto">#{{ $order->order_code }}</p>
                        </div>
                        <div class="flex mb-1">
                            <p class="font-light text-sm p-1">Nama Pemesan : </p>
                            <p class="bg-custom-secondary font-light text-sm px-1 py-1 w-auto">{{ $order->customer->name }}</p>
                        </div>
                        <div class="flex mb-1">
                            <p class="font-light text-sm p-1">Email Pemesan : </p>
                            <p class="bg-custom-secondary font-light text-sm px-1 py-1 w-auto">{{ $order->customer->email }}</p>
                        </div>
                    </div>
                    @foreach($order->items as $item)
                    <div class="flex md:flex-row flex-col px-4 py-2">
                        <div class="flex md:border-t-0 border-t-2 w-full">
                            <div class="flex flex-row justify-between w-full">
                                <div class="md:font-bold md:text-sm text-xs md:px-4 py-2">
                                    {!! $item->detail[0] !!}
                                    <p class="text-sm text-left flex">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="#25314C" xmlns="http://www.w3.org/2000/svg"><g><path d="M22.5 16.7V19c0 .3-.2.5-.5.5h-3.7c-.2 0-.3-.1-.3-.3V18c0-2-.7-3.8-2.1-5.2-.1-.1-.1-.3 0-.4.1-.1.1-.1.2-.1h2c2.3-.1 4.2 1.6 4.4 3.9v.5zm-6 1.3v3c0 .3-.2.5-.5.5H2c-.3 0-.5-.2-.5-.5v-3c0-2.5 1.4-5.5 5.5-5.5h4c4.1 0 5.5 3 5.5 5.5z" style="opacity: 0.4;"></path><path d="M19.6 8.8c-.3 1-1.1 1.7-2 2-1.4.5-3-.1-3.8-1.3-.1-.1-.1-.2 0-.3.6-1.1.8-2.4.6-3.6 0-.1 0-.2.1-.3.6-.5 1.3-.7 2-.7 1.8 0 3.2 1.5 3.2 3.2.1.3 0 .6-.1 1zM9 2.5c2.2 0 4 1.8 4 4s-1.8 4-4 4-4-1.8-4-4 1.8-4 4-4z"></path></g></svg>
                                        <span class="pl-2 md:text-sm text-xs">{{ $item->quantity }}</span>
                                    </p>
                                </div>
                            </div>
                            <div class="flex justify-end md:w-full">
                                <div class="md:block hidden"></div>
                                <div class="flex flex-col py-2 justify-between">
                                    <div class="flex font-bold items-center py-2 md:text-sm text-[10px]">
                                        Status :
                                        <p class="md:text-sm text-[10px] text-center ml-1 {{ $order->payment_status_color }}">
                                            {{ $order->payment_status_text }}
                                        </p>
                                    </div>
                                    <div>
                                        <p class="md:text-sm text-xs text-center font-mediumbold">
                                            Total : {{ number_format($item->amount * $item->quantity, '0', ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @if($order->payment_status_text !== 'Belum Dibayar')
                    @if($order->scan_count > 0)
                        <div class="flex justify-center p-2">
                            <p class="text-red-500 font-bold">Sudah kadarluarsa dan digunakan, tidak berlaku lagi</p>
                        </div>
                    @else
                        <div class="flex justify-center p-2">
                            <p class="text-green-500 font-bold">Sudah diverifikasi dan sesuai</p>
                        </div>
                    @endif
                @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection