<x-layout-site>
    <x-slot:title>Tin tức</x-slot:title>

    <section class="max-w-6xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-20">
            📰 Tất cả bài viết{{ isset($topic_name) ? ' ' . $topic_name : '' }}
        </h1>
        

        <div id="post-list" class="space-y-6">
            @foreach ($list as $item)
                <div class="flex gap-4  pb-4">
                    <div class=" w-60 h-40  overflow-hidden ">
                        <a href="{{ route('site.post_detail', $item->slug) }}">
                            <img src="{{ asset('assets/image/post/' . $item->thumbnail) }}" alt="{{ $item->title }}"
                                class="w-full h-full  ">
                        </a>

                    </div>

                    <div class="flex-1">
                        <h2 class="text-lg font-semibold leading-tight hover:text-red-600 transition">
                            <a href="{{ route('site.post_detail', $item->slug) }}">
                                {{ $item->title }}
                            </a>
                        </h2>

                        <h1 class="text-gray-500">{{ $item->created_at->locale('vi')->isoFormat('dddd DD-MM-YYYY [lúc] HH[h]mm') }}
                            | {{ $item->topic_name }}</h1>


                    </div>
                </div>
            @endforeach
        </div>

        <div class="px-6 pt-4" id="pagination">
            {{ $list->links() }}
        </div>
        
    </section>
</x-layout-site>


<script>
    // Khi bấm vào phân trang
    document.addEventListener('click', function(e) {
        if (e.target.closest('#pagination a')) {
            e.preventDefault();
            let url = e.target.closest('#pagination a').href;

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                // Cập nhật danh sách bài viết
                const newPostList = doc.querySelector('#post-list').innerHTML;
                document.getElementById('post-list').innerHTML = newPostList;

                // Cập nhật lại phân trang
                const newPagination = doc.querySelector('#pagination').innerHTML;
                document.getElementById('pagination').innerHTML = newPagination;

                // Cuộn lên đầu bài viết
                window.scrollTo({
                    top: document.getElementById('post-list').offsetTop - 100,
                    behavior: 'smooth'
                });
            })
            .catch(error => console.error('❌ Lỗi phân trang:', error));
        }
    });
</script>
