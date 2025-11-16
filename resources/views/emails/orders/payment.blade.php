<x-mail::message>
# Hai, {{ $order->customer->name }}

## Order #{{$order->order_code}}
Menunggu pembayaran {{ $wait }} WIB

Segera lakukan pembayaran pesanan Anda dengan rincian sebagai berikut:

@component('mail::table')

| Item                             | Tanggal                       | Quantity             | Harga            | Subtotal                                |
| -------------------------------- |:--------------------------:|:--------------------:|:----------------:|:---------------------------------------:|
@foreach($order->items as $item)
| <x-item-payment :item='$item' /> | {{ $item->date_formated }} | {{ $item->quantity }} |{{ $item->price }}| {{ $item->subtotal }}                  |
@endforeach
@if($order->total_discount > 0)
| Diskon                         |                             |                       |                 | {{ $order->discount_formated }}        |
@endif
| <h1>Total</h1>                   |                             |                       |                 | <h1>{{ $order->amount_formated }}</h1> |
@endcomponent

<x-mail::button :url="route('customer.process-payment', $order)">
Proses untuk pembayaran
</x-mail::button>

@component('mail::subcopy')
    Dengan mengklik tombol Pembayaran. Anda menyetujui pada 
    <a href="{{ route('page.show', ['page' => 'term-of-service']) }}" target="_blank" class="text-blue-500">Syarat dan Ketentuan </a>
    dan 
    <a href="{{ route('page.show', ['page' => 'privacy-policy']) }}" target="_blank" class="text-blue-500">Privasi dan Kebijakan</a>
@endcomponent
Terimakasih,<br>
{{ config('app.name') }}
</x-mail::message>
