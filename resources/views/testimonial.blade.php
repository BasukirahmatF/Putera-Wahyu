<link href="https://cdn.jsdelivr.net/npm/tailwindcss@^2.0/dist/tailwind.min.css" rel="stylesheet">
<style>
    .rate {
        direction: rtl;
        unicode-bidi: bidi-override;
    }
    .rate input:checked ~ label {
        color: #ffc700;
    }
    .rate input:not(:checked) ~ label:hover,
    .rate input:not(:checked) ~ label:hover ~ label {
        color: #deb217;
    }
    .rate input:checked + label:hover,
    .rate input:checked + label:hover ~ label,
    .rate input:checked ~ label:hover,
    .rate input:checked ~ label:hover ~ label,
    .rate label:hover ~ input:checked ~ label {
        color: #c59b08;
    }
</style>
<div class="max-w-4xl mx-auto pt-6 relative">
    <div class="flex justify-between mb-6">
        <button id="openTestimonialForm" class="px-4 py-2 md:text-sm text-xs text-primary bg-custom-yellow rounded-md hover:bg-orange-600 transition">Berikan Ulasan</button>
    </div>
    <div id="testimonialFormContainer" class="absolute z-50 mb-6 p-4 bg-white h-fit shadow-lg transform md:translate-x-1/2 -translate-x-1/2  rounded-lg hidden">
        <form class="" action="{{ route('testimonial.store') }}" method="post">
            @csrf
            <div class="rate">
                <input type="radio" id="star5" class="hidden" name="star_rating" value="5"/>
                <label for="star5" title="text" class="cursor-pointer text-gray-300 text-3xl hover:text-yellow-400">★</label>
                <input type="radio" id="star4" class="hidden" name="star_rating" value="4"/>
                <label for="star4" title="text" class="cursor-pointer text-gray-300 text-3xl hover:text-yellow-400">★</label>
                <input type="radio" id="star3" class="hidden" name="star_rating" value="3"/>
                <label for="star3" title="text" class="cursor-pointer text-gray-300 text-3xl hover:text-yellow-400">★</label>
                <input type="radio" id="star2" class="hidden" name="star_rating" value="2"/>
                <label for="star2" title="text" class="cursor-pointer text-gray-300 text-3xl hover:text-yellow-400">★</label>
                <input type="radio" id="star1" class="hidden" name="star_rating" value="1"/>
                <label for="star1" title="text" class="cursor-pointer text-gray-300 text-3xl hover:text-yellow-400">★</label>
            </div>
            
            <div class="mb-4">
                <label for="description_testimonial" class="block text-sm font-medium text-gray-700">Ulasan Anda :</label>
                <textarea name="description_testimonial" id="description_testimonial" rows="4" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required></textarea>
            </div>
            <div class="flex justify-end space-x-4">
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition">Kirim</button>
                <button type="button" id="closeTestimonialForm" class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 transition">Tutup</button>
            </div>
        </form>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var openButton = document.getElementById('openTestimonialForm');
        var closeButton = document.getElementById('closeTestimonialForm');
        var formContainer = document.getElementById('testimonialFormContainer');

        openButton.addEventListener('click', function () {
            formContainer.style.display = 'block';
        });

        closeButton.addEventListener('click', function () {
            formContainer.style.display = 'none';
        });
    });
</script>

