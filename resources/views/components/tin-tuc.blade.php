<section class="news bg-gradient-to-b from-[#fdfbfb] to-[#ebedee] py-10">
    <div class="container max-w-7xl mx-auto">
      
        
        <h1 class="mb-3 text-3xl">
            <strong class="border-b-2 border-[#c12e37]">📰 Tin Nổi Bật</strong>
        </h1>

        <div class="flex flex-wrap justify-center gap-8 mt-10">
            @foreach ($post_list as $item)
            <div class="w-72 h-[400px] bg-white rounded-lg shadow-md hover:shadow-xl transition duration-300 border border-gray-100 group overflow-hidden">
                <a href="{{ route('site.post_detail', $item->slug) }}">
                    <div class="overflow-hidden">
                        <img class="w-full  h-48 object-cover rounded-t-lg group-hover:scale-105 transition duration-300"
                            src="{{ asset('assets/image/post/' . $item->thumbnail) }}" alt="{{ $item->title }}">
                    </div>
                    <div class="p-4">
                        <h1 class="font-semibold text-lg text-gray-800 mb-2 group-hover:text-[#fe5000] transition">
                            {{ $item->title }}
                        </h1>
                        <p class="text-sm text-gray-600 line-clamp-3">
                            {{ $item->description }}
                        </p>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
