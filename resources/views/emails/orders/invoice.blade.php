<x-mail::message>
# Hai, {{ $order->customer->name }}

## Order #{{$order->order_code}}
# Pembayaran diverifikasi dan pesanan telah dicatat

Email ini adalah tiket valid pesanan Anda dengan rincian sebagai berikut:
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

@component('mail::panel')
    {{ $order->payment_status_text }}
@endcomponent

@component('mail::subcopy')
    Setiap pesanan dengan email ini membuktikan bahwa Anda menerima dan menyetujui.
    <a href="{{ route('page.show', ['page' => 'term-of-service']) }}" target="_blank" class="text-blue-500">Syarat dan Ketentuan </a>
    dan 
    <a href="{{ route('page.show', ['page' => 'privacy-policy']) }}" target="_blank" class="text-blue-500">Privasi dan Kebijakan</a>
@endcomponent
Terimakasih,<br>
{{ config('app.name') }}
</x-mail::message>
