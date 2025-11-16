<div class="px-6 py-4 mb-1 shadow items-center flex flex-col border-2 border-gray-200 rounded-md scale-100 hover:scale-105 hover:z-30 bg-white">
    <div class="flex md:w-auto md:h-auto h-fit mx-2">
        <img class="md:w-30 w-26 md:h-28 h-24" src="{{ $car->image_url }}" alt="{{ $car->name }}"/>
    </div>
    <div class="flex flex-col w-full mt-4">
        <div class="w-full flex flex-row md:w-5/6 justify-between">
            <div class="md:w-3/6 w-3/6">
                <div class="">
                    <p class="font-bold text-md">{{ $car->name }}</p>
                </div>
            </div>
            <div class="items-end md:w-2/6">
                <p class="font-bold text-sm">Rp{{ number_format($car->price, 0, ',', '.') }}</p>
            </div>
        </div>
        <div class="flex flex-row justify-around mt-2">
            <div class="flex flex-col w-full">
                <div class="flex w-full mt-2 gap-1 items-center">
                    <svg class="w-4 h-4 my-auto" viewBox="0 0 24 24" fill="#25314C" xmlns="http://www.w3.org/2000/svg"><path d="M16.08 10.389a.75.75 0 0 1 .931-.509 1.156 1.156 0 0 0 .329.04 1.583 1.583 0 0 0 .4-3.114.75.75 0 0 1 .377-1.452 3.083 3.083 0 0 1-.778 6.066 2.645 2.645 0 0 1-.751-.1.75.75 0 0 1-.508-.931Zm2.82 1.542h-.03a.75.75 0 0 0-.027 1.5 2.383 2.383 0 0 1 2.407 2.58V18a.75.75 0 0 0 1.5 0v-1.99a3.822 3.822 0 0 0-3.85-4.079ZM6.67 11.42a2.655 2.655 0 0 0 .751-.1A.75.75 0 1 0 7 9.88a1.156 1.156 0 0 1-.329.04 1.588 1.588 0 0 1-.394-3.12.75.75 0 1 0-.377-1.456 3.087 3.087 0 0 0 .77 6.076Zm-.811 1.23a.74.74 0 0 0-.779-.719 3.823 3.823 0 0 0-3.83 4.079V18a.75.75 0 0 0 1.5 0v-1.99a2.351 2.351 0 0 1 2.391-2.58.749.749 0 0 0 .718-.78ZM8.258 7a3.75 3.75 0 1 1 3.75 3.75A3.754 3.754 0 0 1 8.258 7Zm1.5 0a2.25 2.25 0 1 0 2.25-2.25A2.253 2.253 0 0 0 9.758 7Zm4.019 5.139h-3.554a4.889 4.889 0 0 0-5.2 5.211V20a.75.75 0 0 0 1.5 0v-2.65a3.441 3.441 0 0 1 3.7-3.711h3.554a3.441 3.441 0 0 1 3.7 3.711V20a.75.75 0 0 0 1.5 0v-2.65a4.889 4.889 0 0 0-5.2-5.211Z"></path></svg>
                    <p class="md:text-sm text-xs text-gray-600 ">{{ $car->capacity}}</p>
                </div>
                <div class="flex w-full mt-2 gap-1">
                    <svg class="w-4 h-4 my-auto" viewBox="0 0 24 24" fill="#25314C" xmlns="http://www.w3.org/2000/svg"><path d="m20.049 10.433-.088-.683h1.038a.75.75 0 0 0 0-1.5h-1.23l-.111-.863c-.244-1.471-.52-3.137-3.701-3.137H8.04c-3.181 0-3.457 1.667-3.705 3.165l-.107.835h-1.23a.75.75 0 0 0 0 1.5h1.038l-.087.683c-.492.172-.845.435-1.062.681-.502.569-.719 1.36-.611 2.227l.39 3.124c.143 1.144.544 2.578 2.083 3.084V21a.75.75 0 0 0 1.5 0v-1.25h11.5V21a.75.75 0 0 0 1.5 0v-1.451c1.538-.506 1.939-1.94 2.083-3.084l.39-3.124c.108-.867-.108-1.658-.611-2.228-.217-.246-.57-.508-1.062-.681ZM8.041 5.75h7.917c1.909 0 1.988.474 2.217 1.855l.338 2.645H5.486l.334-2.617c.233-1.408.312-1.883 2.221-1.883Zm11.803 10.529c-.187 1.492-.635 1.971-1.844 1.971H6c-1.209 0-1.658-.479-1.844-1.971l-.39-3.124c-.054-.434.033-.806.247-1.048.208-.237.542-.356.992-.356h13.99c.45 0 .784.12.992.356.214.242.301.614.247 1.049l-.39 3.124ZM9.75 3a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 0 1.5h-3A.75.75 0 0 1 9.75 3Zm8.28 11.47a.75.75 0 1 1-1.06 0c.28-.28.78-.28 1.06 0Zm-11 0a.75.75 0 1 1-1.059 1.06.75.75 0 0 1 1.059-1.06Zm8.22.53a.75.75 0 0 1-.75.75h-5a.75.75 0 0 1 0-1.5h5a.75.75 0 0 1 .75.75Z"></path></svg>
                    <p class="md:text-sm text-xs text-gray-600">{{ $car->transmission}}</p>
                </div>
            </div>
            <div class="my-auto">
                <div class="flex flex-row gap-2 justify-end">
                    <button type="submit" class="text-white bg-custom-yellow hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-6 py-2 add" wire:click="addCart" wire:loading.remove>Pesan</button>
                    <div wire:loading.delay.long>
                        menambahkan...
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>