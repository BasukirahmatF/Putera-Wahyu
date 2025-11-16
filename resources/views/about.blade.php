@extends('layouts.home')
@section('content')

    <section class="py-14 bg-white w-full mx-auto max-w-5xl md:py-14 px-4 mt-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-1 gap-8">
                <div class="m-auto">
                    <img src="{{ asset($setting->getValue('G_SITE_LOGO')) }}" class="md:h-64 h-32 object-fit" alt="company logo" />
                </div>
                <div class="content-center">
                    <h2 class="text-2xl font-bold mb-4">Mengenal Putera Wahyu Trans Solutions</h2>
                    <p class="text-justify">
                        Putera Wahyu Trans Solutions merupakan agensi pada bidang travel kami berkomitmen untuk merevitalisasi 
                        industri transportasi di Jawa Tengah. Dengan keahlian kami dalam bidang jasa transportasi, 
                        kami memungkinkan Anda untuk merencanakan dan memesan rencana perjalanan yang disesuaikan ke berbagai tujuan.
                        Pilih dan pesan paket transportasi atau objek wisata yang sesuai dengan kebutuhan Anda! 
                        Tim kami siap memandu Anda dan memberikan pengalaman yang tak terlupakan.
                    </p>
                </div>
               
            </div>
        </div>
        <div class="flex justify-center mt-6 px-4">
            <div class="relative w-full h-96 overflow-hidden rounded-lg shadow-lg">
                <iframe 
                    class="w-full h-full"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d114463.02359119547!2d109.25372422681704!3d-7.528511368212311!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e65479fd40a3963%3A0x9a98959a07141a1e!2sPutera%20Wahyu%20Trans%20Solutions!5e0!3m2!1sid!2sid!4v1728463151065!5m2!1sid!2sid" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
            </div>
        </div>
        
    </section>
    
@endsection