<x-mail::message>
# Hai, {{ $customer->name }}

## Selamat Bergabung di {{ config('app.name', 'Putera Wahyu') }}
Untuk mulai menggunakan layanan kami, silakan aktifkan akun Anda dengan mengklik tombol aktivasi di bawah.

<x-mail::button url="{{ route('customer.active', $customer) }}">
    Aktivasi Akun
</x-mail::button>


<div> Jika tombol tidak berfungsi silakan klik tautan di bawah ini: </div>
<div>
    <a href="{{ route('customer.active', $customer) }}">
        {{ route('customer.active', $customer) }}
    </a>
</div>

Terimakasih,<br>
{{ config('app.name') }}
</x-mail::message>
