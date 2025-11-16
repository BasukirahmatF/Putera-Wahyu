<div class="w-full mx-auto max-w-7xl px-2 py-5">
    <x-dialog z-index="z-50" blur="md" align="center" />
    <div class="mx-auto p-6 flex flex-col min-h-screen">
        <div class="border-b-2 lg:mb-6 md:mb-8 mb-5 pb-2 border-custom-secondary">
            <p class="md:text-left text-left font-bold tracking-wide">Troli Saya</p>
        </div>
        <div class="w-full flex flex-col md:flex-row gap-4">
            @if(count($carts) > 0)
                <div class="w-full md:w-3/4">
                    <div class="flex flex-col gap-4">
                        @foreach($carts as $cart)
                            <div class="flex flex-col shadow-md px-4 py-2 border-2 rounded-md">
                                <div class="flex md:flex-row flex-col border-b-2">
                                    <div class="text-red-700 hover:text-red-400 bg-red-300 rounded-full ml-auto p-1 md:hidden block" wire:click="removeItem('{{ $cart['id'] }}')">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                    </div>
                                    <img class="md:w-3/12 w-full md:h-2/12 h-2/5 rounded-md p-4" src="{{asset($cart['detail'][1])}}">
                                    <div class="md:text-sm text-xs font-mediumbold px-4 pb-4 md:pt-4 pt-0 w-full">
                                        {!! $cart['detail'][0] !!}
                                        <div class="flex">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#25314C" xmlns="http://www.w3.org/2000/svg"><g><path d="M22.5 16.7V19c0 .3-.2.5-.5.5h-3.7c-.2 0-.3-.1-.3-.3V18c0-2-.7-3.8-2.1-5.2-.1-.1-.1-.3 0-.4.1-.1.1-.1.2-.1h2c2.3-.1 4.2 1.6 4.4 3.9v.5zm-6 1.3v3c0 .3-.2.5-.5.5H2c-.3 0-.5-.2-.5-.5v-3c0-2.5 1.4-5.5 5.5-5.5h4c4.1 0 5.5 3 5.5 5.5z" style="opacity: 0.4;"></path><path d="M19.6 8.8c-.3 1-1.1 1.7-2 2-1.4.5-3-.1-3.8-1.3-.1-.1-.1-.2 0-.3.6-1.1.8-2.4.6-3.6 0-.1 0-.2.1-.3.6-.5 1.3-.7 2-.7 1.8 0 3.2 1.5 3.2 3.2.1.3 0 .6-.1 1zM9 2.5c2.2 0 4 1.8 4 4s-1.8 4-4 4-4-1.8-4-4 1.8-4 4-4z"></path></g></svg>
                                            <span class="pl-2">{{$cart['qty']}}</span>
                                        </div>
                                    </div>
                                    <div class="md:w-[10%] w-auto md:p-2 p-0 flex md:flex-col flex-row">
                                        <div class="text-red-700 hover:text-red-400 bg-red-300 rounded-full ml-12 mt-2 p-1 md:block hidden" wire:click="removeItem('{{ $cart['id'] }}')">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                        </div>
                                        <div class="flex flex-row gap-2 items-center md:pt-12 pt-0">
                                        </div>
                                    </div>
                                </div>
                                <div class="flex flex-row justify-between py-2 px-2">
                                    <div class="">
                                    </div>
                                    <div class="font-semibold md:text-md text-sm">
                                        Subtotal : Rp{{ number_format($cart['price'] * $cart['qty'], '0', ',', '.') }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <div class="w-full lg:flex-1 md:block hidden">
                    <div class="shadow-md p-4 border-2 rounded-lg">
                        <p class="text-left font-bold md:texs-lg text-sm mb-4">Detail Pembayaran</p>
                        @if ($discountHtml > 0)
                            <div class="flex flex-row w-[95%] pb-2">
                                <p class="text-xs text-justify text-current font-product tracking-normal w-[80%]">Diskon Membership Tiap Item</p>
                                <span class="text-xs text-yellow-800 text-justify text-current font-product tracking-normal">
                                    {!! $discountHtml !!}
                                </span>
                            </div>
                        @endif
                        <div class="flex flex-row border-b-2 w-[95%] pb-2">
                            <p class="text-xs text-justify text-current font-product tracking-normal w-[80%]">Total Pesanan</p>
                            <span class="text-xs text-justify text-current font-product tracking-normal">
                                Rp{{ number_format($total, '0', ',', '.') }}
                            </span>
                        </div>
                        <div class="w-full my-5">
                            <button id="show-popup" class="text-white bg-custom-yellow hover:bg-custom-secondary hover:text-custom-blue font-bold rounded-lg text-sm px-5 py-2 w-full">Bayar</button>
                        </div>
                    </div>
                </div>
                <div class="md:hidden block fixed bottom-0 left-0 z-50 w-full bg-white border-t border-gray-200 dark:bg-gray-700 dark:border-gray-600">
                    <div class="w-full lg:flex-1">
                        <div class="shadow-lg p-4 border-2 rounded-lg">
                            <p class="text-left font-bold md:texs-lg text-sm mb-4">Detail Pembayaran</p>
                            <div class="flex flex-row w-[95%] pb-2">
                                @if ($discountHtml > 0)
                                <p class="text-xs text-justify text-current font-product tracking-normal w-[80%]">Diskon Membership Tiap Item</p>
                                <span class="text-xs text-justify text-current font-product tracking-normal">
                                    {!! $discountHtml !!}
                                </span>
                                @endif
                            </div>
                            <div class="flex flex-row border-b-2 w-[95%] pb-2">
                                <p class="text-xs text-justify text-current font-product tracking-normal w-[80%]">Total Pesanan</p>
                                <span class="text-xs text-justify text-current font-product tracking-normal">
                                    Rp{{ number_format($total, '0', ',', '.') }}
                                </span>
                            </div>
                          <div class="w-full my-5">
                            <button id="show-popup1" class="text-white bg-custom-yellow hover:bg-custom-secondary hover:text-custom-blue font-bold rounded-lg text-sm px-5 py-2 w-full">Bayar</button>
                        </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="mb-5 w-full flex h-[50vh] " id="wait">
                    <div class="m-auto ">
                        <img class="w-60 h-40" src="{{ asset('images/no-item.svg') }}" alt="">
                        <p class="font-normal text-gray-400 text-1xl text-center mt-2">Anda belum memilih item</p>
                    </div>
                </div>
                    
                @endif
        </div>

    
        <div id="popup-modal"  class="absolute w-full h-full left-0 top-0 hidden">
            <div class="relative w-full h-full flex">
                <div class="w-full h-full bg-white opacity-[90%]" style="/* From https://css.glass */
                background: rgba(255, 255, 255, 0.2);
                border-radius: 16px;
                box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
                backdrop-filter: blur(5px);
                -webkit-backdrop-filter: blur(5px);
                border: 1px solid rgba(255, 255, 255, 0.3);"></div>
                <div tabindex="-1" class="flex bg-transparent m-auto overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center md:inset-0 ">
                    <div class="relative p-4 w-fit m-auto">
                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                            <button type="button" class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="popup-modal">
                                <svg class="hidden w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                            <div class="p-4 md:p-5 text-center">
                                <svg class="mx-auto mb-4 text-gray-400 w-12 h-12 dark:text-gray-200" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                </svg>
                                <p class="mb-5 text-sm font-normal text-gray-500 dark:text-gray-400">Anda yakin untuk melanjutkan pembayaran?</p>
                                <div class="flex w-full">
                                <form wire:submit.prevent="submit" class="w-full">                           
                                    <div class="w-full my-5">
                                        <button type="submit" class="text-white bg-custom-yellow hover:bg-custom-secondary hover:text-custom-blue font-bold rounded-lg text-sm px-5 py-2 w-full">Bayar</button>
                                    </div>
                                </form>
                                <button id="popup-modal-close" data-modal-hide="popup-modal" type="button" class="h-fit w-full ms-3 my-auto px-5 py-2 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700">Batal</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    
        </div>
    
    
        <div id="popup-modal1"  class="absolute w-full h-full left-0 top-0 hidden">
            <div class="relative w-full h-full flex">
                <div class="w-full h-full bg-white opacity-[90%]" style="/* From https://css.glass */
                background: rgba(255, 255, 255, 0.2);
                border-radius: 16px;
                box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
                backdrop-filter: blur(5px);
                -webkit-backdrop-filter: blur(5px);
                border: 1px solid rgba(255, 255, 255, 0.3);"></div>
                <div tabindex="-1" class="flex bg-transparent m-auto overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center md:inset-0 ">
                    <div class="relative p-4 w-fit m-auto">
                        <div class="relative bg-white overflow-y-auto rounded-lg shadow dark:bg-gray-700">
                            <button type="button" class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="popup-modal">
                                <svg class="hidden w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                            <div class="p-4 md:p-5 text-center">
                                <svg class="mx-auto mb-4 text-gray-400 w-12 h-12 dark:text-gray-200" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                </svg>
                                <p class="mb-5 text-sm font-normal text-gray-500 dark:text-gray-400">Anda yakin untuk melanjutkan pembayaran?</p>
                                <div class="flex w-full">
                                <form wire:submit.prevent="submit" class="w-full">                           
                                    <div class="w-full my-5">
                                        <button type="submit" class="text-white bg-custom-yellow hover:bg-custom-secondary hover:text-custom-blue font-bold rounded-lg text-sm px-5 py-2 w-full">Bayar</button>
                                    </div>
                                </form>
                                <button id="popup-modal-close1" data-modal-hide="popup-modal" type="button" class="h-fit w-full ms-3 my-auto px-5 py-2 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700">Batal</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    
        </div>

       
        
    </div>
</div>

<script>

    $('#show-popup').on('click',()=>{
        $('#popup-modal').show();
    })

    $('#popup-modal-close').on('click',()=>{
        $('#popup-modal').hide();
        
    })
     $('#show-popup1').on('click',()=>{
        $('#popup-modal1').show();
    })

    $('#popup-modal-close1').on('click',()=>{
        $('#popup-modal1').hide();
        
    })
</script>
