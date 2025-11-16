<x-mail::message>
# Hai, {{ $customer->name }}

## Password anda telah diubah.
Jika Anda tidak melakukan perubahan pada kata sandi, kemungkinan besar akun Anda telah disusupi. Untuk mendapatkan akses kembali ke akun Anda, Anda harus menghubungi kami melalui email ini.

Terimakasih,<br>
{{ config('app.name') }}
</x-mail::message>
