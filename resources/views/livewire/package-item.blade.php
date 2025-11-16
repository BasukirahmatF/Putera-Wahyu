    <div class="w-full space-y-4 px-4 py-4">
        <div class="jumlah w-full flex flex-col justify-center mt-2" id="jumlah-section">
            @if (session()->has('error'))
            <div class="bg-red-500 text-white md:text-sm text-xs mb-2 p-2 rounded">
                {{ session('error') }}
            </div>
            @endif
            @if($quantity > 0)
            <div class="flex mb-2">
                <h3 class="font-bold w-full">Total Pemesanan</h3>
                <div class="text-1xl font-semibold w-full text-center mb-2">
                    <span class="font-medium text-green-700">Rp {{ number_format($total, '0', ',', '.') }}</span>
                </div>
            </div>
             @endif
            <div class="flex flex-row justify-around w-full">
                <p class="text-left text-sm w-full">Jumlah Orang :</p>
                <div class="flex flex-row text-1xl items-center w-full px-4">
                    <div class="text-custom-yellow hover:text-custom-blue" wire:click="decrement">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="w-full text-center border-b border-gray-400">
                        {{ $quantity }}
                    </div>
                    <div class="text-custom-yellow hover:text-custom-blue" wire:click="increment">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <small class="text-gray-500">(Minimal 4 orang)</small>

        </div>
        <div class="flex flex-row justify-around w-full">
        <p class="text-left text-sm w-full my-auto">Tentukan Tanggal :</p>
        <input type="date" id="first_name" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-blue-500 focus:border-blue-500 block py-2 px-4" placeholder="Date" required autocomplete="off" name="date" wire:model.defer="date" min="{{ now()->format('Y-m-d') }}">
        </div>
        
        <div class="keranjang w-full flex flex-col gap-2 justify-center py-4" id="keranjang-section">
            <button class="w-full text-white bg-custom-yellow font-normal rounded-lg text-sm px-5 py-2.5 flex justify-center hover:shadow-md" wire:click="addCart">
                <p class="transition-transform ease-in-out delay-150 transform hover:-translate-y-0 hover:text-[14px]">
                    Tambahkan Pesanan 
                </p>
             </button>
        </div>
        
        
    </div>
  
    
