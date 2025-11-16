<div class="relative inline-flex items-center py-2 px-1 md:mt-0 mt-2">
<a id="cart-link" href="{{ route('customer.cart') }}" class="text-sm font-medium text-center md:ml-4 md:mr-4 mr-2">
    <svg class="my-auto fill-custom-yellow" width="20" height="20" viewBox="0 0 24 24" fill="#25314C" xmlns="http://www.w3.org/2000/svg"><path d="M9.021 22.25a1.25 1.25 0 0 1-.01-2.5h.01a1.25 1.25 0 0 1 0 2.5Zm9.25-1.25a1.25 1.25 0 0 0-1.25-1.25h-.01a1.25 1.25 0 1 0 1.26 1.25ZM13 13.75a.75.75 0 1 1 0-1.5h7.068a.3.3 0 0 0 .3-.252l.6-3.638A2 2 0 0 0 19 6H6.941l-.209-1.386A2.729 2.729 0 0 0 4.01 2.25h-.26a.75.75 0 0 0 0 1.5H4a1.261 1.261 0 0 1 1.249 1.082L6.75 15.28A1.994 1.994 0 0 0 8.73 17H17a2.579 2.579 0 0 0 2.95-2.46l.071-.435s.065-.355-.272-.355Z"></path></svg>
    @if($cart != 0)
    <div id="cart-count" class="absolute inline-flex items-center justify-center w-3 h-3 text-xs font-bold text-white bg-custom-yellow border-2 border-white rounded-full top-1 md:right-3 right-2 dark:border-gray-900"></div>
    @endif
</a>
</div>