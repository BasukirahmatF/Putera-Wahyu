<!-- resources/views/mail/custom_booking.blade.php -->

<x-mail::message>
# Pemesanan Custom Baru

## Booking Detail

@component('mail::table')
| Item                      | Detail                     |
| ------------------------- |:--------------------------:|
| **Jenis Tour**            | {{ $booking->tour_type }}       |
| **Nama**                  | {{ $booking->name }}       |
| **Nomor HP**              | {{ $booking->phone }}      |
| **Email**                 | {{ $booking->email }}      |
| **Jumlah Peserta**        | {{ $booking->participants }}|
| **Meeting Point**         | {{ $booking->meeting_point }}|
| **Tanggal**               | {{ $booking->date }}       |
| **Jumlah Hari**           | {{ $booking->days }}       |
@endcomponent

@component('mail::panel')
    Harap tinjau kemballi pemesanan di atas.
@endcomponent

<!--Terimakasih,<br>-->
<!--{{ config('app.name') }}-->
</x-mail::message>
