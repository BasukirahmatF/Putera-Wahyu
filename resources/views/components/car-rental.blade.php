<form method="GET" action="{{ route('car.index') }}">
    <!-- @csrf -->
    <div class="grid grid-cols-1 md:grid-cols-1 gap-2" id="form-wrapper">
        <div class="flex grid-cols-3 gap-1">
            <div class="w-auto flex-1 md:ml-2 relative">
                <input type="number" id="person" class="md:text-sm text-xs bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3" placeholder="Jumlah Orang" name="person" autocomplete="off" value="{{ $person }}">
            </div>
            <div class="w-1/5 md:w-auto flex-1 md:ml-2">
                <input type="date" id="date" class="md:text-sm text-xs bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3" placeholder="Tanggal" required autocomplete="off" name="date" value="{{ $date }}" min="{{ now()->format('Y-m-d') }}" id="selectedDate">
            </div>
            <div class="w-1/6 md:w-auto md:ml-2 flex flex-row justify-end md:justify-end">
                <button class="w-full text-white bg-custom-yellow focus:outline-none rounded-lg text-sm md:px-4 px-0 py-2 text-center dark:hover:bg-custom-yellow" type="submit">Cari</button>
            </div>
        </div>
    </div>
    
</form>