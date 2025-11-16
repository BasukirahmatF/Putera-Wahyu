@extends('layouts.home')

@section('content')
    <div class="w-full mx-auto max-w-7xl px-2 py-5">
        <div class="mx-auto p-6 flex flex-col min-h-screen">
            <div class="font-bold text-2xl mb-5 w-full" id="wait">
                <img class="w-60 h-40" src="{{ asset('images/paypending.svg') }}" alt="">
                Menunggu Pembayaran....</div>
            <div class="font-bold text-2xl" id="status"></div>
            <div class="w-full flex mt-4 justify-center">
                <div class="hidden" id="pay-button">
                    <img class="w-60 h-40 mb-4" src="{{ asset('images/paypending.svg') }}" alt="">
                    <button type="submit" class="mx-auto text-white bg-custom-yellow hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-white w-full">Lakukan Pembayaran</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
@if(app()->isProduction()) 
<script src="https://app.midtrans.com/snap/snap.js" data-client-key="{{ $setting->getValue('midtrans_client_key') }}"></script>
@else
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ $setting->getValue('midtrans_client_key') }}"></script>
@endif
<script>
    const action = {
            onSuccess: function(result) {
                console.log(result)
                fetch("{{ route('api.order.update', $order) }}", { 
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ payment_status: 1, result })
                })
                .then(res => res.json())
                .then(res => {
                    location.href = res.show
                })
            },
            onPending: function(result) {
                console.log(result)
                fetch("{{ route('api.order.update', $order) }}", { 
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ payment_status: 3, result })
                })
                .then(res => res.json())
                .then(res => {
                    location.href = res.show
                })
            },
            onError: function(result) {
                console.log(result)
                fetch("{{ route('api.order.update', $order) }}", { 
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ payment_status: 2, result })
                })
                .then(res => res.json())
                .then(res => {
                    location.href = res.show
                })
            },
            onClose: function() {
                document.getElementById('wait').classList.add('hidden')
                document.getElementById('pay-button').classList.remove('hidden')
            }
        }
    const payButton = document.querySelector('#pay-button');
    payButton.addEventListener('click', function(e) {
        e.preventDefault();
        snap.pay('{{ $snap_token }}', action);
    })
    snap.pay('{{ $snap_token }}', action);
</script>
@endsection