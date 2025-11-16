@extends('customer.partials.layout')

@section('main')
    <div class="px-4">
        <p class="text-2xl font-bold mb-6 border-b-2 border-gray-200">Pesanan Saya</p>
            @if (session()->has('message'))
                <x-alert type="{{ session()->get('message.type') }}" message="{{ session()->get('message.message') }}" />
            @endif

        <div class="overflow-x-auto overflow-x-scroll shadow-md sm:rounded-lg">
            @if ($orders->isEmpty())
                <p class="text-sm text-gray-500 py-4 px-6">Anda belum melakukan pesanan saat ini.</p>
            @else
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            Kode Pesanan
                        </th>
                        <th scope="col" class="px-4 py-3">
                            Nama Item
                        </th>
                        <th scope="col" class="pr-8 py-3">
                            Tanggal
                        </th>
                        <th scope="col" class="pr-10 py-3">
                            Harga
                        </th>
                        <th scope="col" class="px-4 py-3">
                            Status
                        </th>
                        <th scope="col" class="px-4 py-3">
                            Opsi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr class="bg-white border-b dark:bg-gray-900 dark:border-gray-700">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                           <p class="bg-custom-secondary font-light md:text-sm text-xs p-1 w-auto rounded-lg text-center"> #{{ $order->order_code }}</p>
                        </th>
                        <td class="px-4 py-4">
                            @foreach ($order->items as $item)
                            <p class="lg:text-sm text-xs">{{ $item->description }}</p>
                            @endforeach
                        </td>
                        <td class="md:px-0 px-0 py-4 lg:text-sm md:text-xs text-xs">
                            <p>{{ $order->order_date_formated }}</p>
                        </td>
                        <td class="md:px-0 py-4 text-xs lg:text-sm">
                          <p>Rp. {{ number_format($order->total_amount, '0', ',', '.') }}</p> 
                        </td>
                        <td class="px-4 py-4 lg:text-sm text-xs {{ $order->payment_status_color }}">
                            {{ $order->payment_status_text }}
                        </td>
                        <td class="px-2 py-2">
                            <a href="{{ route('customer.order', $order) }}" target="_blank"><svg class="w-8 h-8"  viewBox="0 0 24 24" fill="#25314C" xmlns="http://www.w3.org/2000/svg"><g><path d="M20.592 13.477a2.877 2.877 0 0 0 0-2.954C19.365 8.469 16.61 5 12 5s-7.365 3.469-8.592 5.523a2.877 2.877 0 0 0 0 2.954C4.635 15.531 7.39 19 12 19s7.365-3.469 8.592-5.523Z" style="opacity: 0.4;"></path><path d="M12 8.5a3.479 3.479 0 0 0-1.045.176 1.631 1.631 0 0 1-2.279 2.28A3.49 3.49 0 1 0 12 8.5Z"></path></g></svg> </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-1">
                {{ $orders->links() }}
            </div>
            @endif
        </div>
    </div>
   
@endsection