<div id="footer" class="relative w-full text-white fixed bottom-0">
  <footer class="bg-gray-300">
    <div class="mx-auto max-w-screen-xl px-4 pb-6 md:px-4 lg:px-6 md:pt-6 pt-8">
      <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        <div>
          <div class="flex text-teal-600 md:justify-start">
            <img src="{{ asset($setting->getValue('G_SITE_LOGO')) }}" class="h-14" alt="company logo" />
          </div>
          <div class="flex items-center">
            <p class="font-product mt-6 leading-relaxed text-gray-700 md:w-2/3 w-full text-left text-xs">
              {{ $setting->getValue('G_SITE_ADDRESS') }}
            </p>
          </div>
        </div>
  
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:col-span-2">
          <div class="text-left">
            <p class="text-lg md:text-sm text-sm font-bold text-gray-900">Hubungi Kami</p> 
            <ul class="mt-4 space-y-1 text-sm">
              <li>
                <a class="text-gray-700 transition hover:text-gray-700/75 hover:border-b-2 hover:border-custom-secondary font-product text-xs md:text-sm" href="{{route('page.about')}}">
                  Tentang Puterawahyu
                </a>
              </li>
              <li>
                <a class="text-gray-700 transition hover:text-gray-700/75 hover:border-b-2 hover:border-custom-secondary font-product text-xs md:text-sm" href="{{route('page.reward')}}">
                  Membership Reward
                </a>
              </li>
              <li>
                <a class="text-gray-700 transition hover:text-gray-700/75 hover:border-b-2 hover:border-custom-secondary font-product text-xs md:text-sm" href="{{ $setting->getValue('G_WHATSAPP_URL') }}">
                  Kontak Kami
                </a>
              </li>
            </ul>
          </div>
  
          <div class="text-left">
            <p class="text-lg md:text-sm text-sm font-bold text-gray-900">Informasi Layanan</p>
            <ul class="mt-4 space-y-1 text-sm">
              <li>
                <a class="text-gray-700 transition hover:text-gray-700/75 hover:border-b-2 hover:border-custom-secondary font-product text-xs md:text-sm" href="{{ route('page.faq_search') }}" >
                  Pusat Bantuan
                </a>
              </li>
              <li>
                <a class="text-gray-700 transition hover:text-gray-700/75 hover:border-b-2 hover:border-custom-secondary font-product text-xs md:text-sm" href="{{ route('page.show', ['page' => 'syarat&ketentuan']) }}">
                  Syarat & Ketentuan
                </a>
              </li>
              <li>
                <a class="text-gray-700 transition hover:text-gray-700/75 hover:border-b-2 hover:border-custom-secondary font-product text-xs md:text-sm " href="{{ route('page.show', ['page' => 'privacy-policy']) }}">
                  Kebijakan Privasi
                </a>
              </li>
            </ul>
          </div>
  
          <div class="text-left">
            <div class="">
              <p class="text-lg md:text-sm text-sm font-bold text-gray-900">Pembayaran</p>
              <div class="items-center md:justify-start mt-4 space-x-2">
                  <div class="grid grid-cols-3 py-1 items-center w-fit gap-2">
                      <img src="{{ asset('images/bank/mandiri.svg') }}" loading="lazy" alt="" class="h-8 object-contain">
                      <img src="{{ asset('images/bank/bri.svg') }}" loading="lazy" alt="" class="h-8 object-contain">
                      <img src="{{ asset('images/bank/bni.svg') }}" loading="lazy" alt="" class="h-8 object-contain">
                      <img src="{{ asset('images/ewallet/gopay.svg') }}" loading="lazy" alt="" class="h-8 object-contain">
                      <img src="{{ asset('images/ewallet/ovo.svg') }}" loading="lazy" alt="" class="h-8 object-contain">
                      <img src="{{ asset('images/bank/bca.svg') }}" loading="lazy" alt="" class="h-8 object-contain">
                  </div>
              </div>
          </div>
        </div>
        

          </div>
        </div>
      </div>
      <hr class="border-gray-300 sm:mx-auto dark:border-gray-700" />
    <span class="block text-center md:text-sm text-xs text-gray-500 dark:text-gray-200 p-2">&copy; {{now()->format('Y')}} {{$setting->getValue('G_SITE_NAME')}}. All Rights Reserved.</span>

    </div>
  </footer>
</div>
