<x-mail::message>
# Hai, {{ $customer->name }}

## Reset Password Request
silakan klik tombol di bawah untuk mengatur ulang akun Anda ke kata sandi baru.

<x-mail::button url="{{ route('customer.forgot-password.show', $customer) }}">
    Reset Kata Sandi
</x-mail::button>

<div> Jika tombol tidak berfungsi silakan klik tautan di bawah ini: </div>
<div>
    <a href="{{ route('customer.forgot-password.show', $customer) }}">
        {{ route('customer.forgot-password.show', $customer) }}
    </a>
</div>

Terimakasih,<br>
{{ config('app.name') }}
</x-mail::message>
