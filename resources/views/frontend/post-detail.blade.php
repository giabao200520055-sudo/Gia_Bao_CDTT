<x-layout-site>
    <x-slot:title>{{ $post_item->title }}</x-slot:title>

    <section class="max-w-6xl mx-auto px-4 py-8">
        <!-- Chi tiết bài viết -->
        <article class="mb-12">
            <h1 class="text-3xl font-bold text-gray-800 leading-tight mb-4">
                {{ $post_item->title }}
            </h1>

            <div class="flex items-center text-gray-500 text-sm mb-6 gap-3">
                <span>{{ $post_item->created_at->locale('vi')->isoFormat('dddd DD-MM-YYYY [lúc] HH[h]mm') }}</span>
                <span>•</span>
                <span>{{ $post_item->topic_name }}</span>
            </div>

            <div class="font-bold mb-5">
                {!! $post_item->description !!}
            </div>

            @if ($post_item->thumbnail)
            <div class="mb-6 flex justify-center">
                <div class=" w-3xl  bg-gray-100 flex items-center justify-center  overflow-hidden">
                    <img src="{{ asset('assets/image/post/' . $post_item->thumbnail) }}" 
                         alt="{{ $post_item->title }}"
                         class="w-full h-full object-fill">
                </div>
            </div>
            
            @endif

            <div class="prose max-w-full">
                {!! $post_item->detail !!}
            </div>
        </article>


        <!-- Bài viết liên quan -->
        <div>
            <h2 class="text-2xl font-bold text-gray-800 py-10">📰 Bài viết liên quan</h2>

            <div class="grid md:grid-cols-2 gap-6">
                @foreach ($post_list as $item)
                    <div class=" overflow-hidden hover:shadow-lg transition bg-white flex gap-4">
                        <a href="{{ route('site.post_detail', $item->slug) }}" class="flex flex-row w-full">
                            @if ($item->thumbnail)
                                <div class="w-56 h-30">
                                    <img src="{{ asset('assets/image/post/' . $item->thumbnail) }}"
                                        alt="{{ $item->title }}" class="w-full h-full object-cover">
                                </div>
                            @endif

                            <div class="p-3 flex flex-col ">
                                <h3 class="text-base font-semibold text-gray-800 leading-snug hover:text-red-600 mb-1">
                                    {{ $item->title }}
                                </h3>
                                <div class="text-xs text-gray-500">
                                    {{ $item->created_at->locale('vi')->isoFormat('dddd DD-MM-YYYY [lúc] HH[h]mm') }}
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

    </section>
</x-layout-site>
