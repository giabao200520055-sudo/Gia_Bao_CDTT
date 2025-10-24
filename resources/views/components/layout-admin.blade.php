<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Shop Evol' }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script src="{{ asset('assets/js/image-preview.js') }}"></script>

    {{ $header ?? '' }}
</head>

<body class="h-screen overflow-hidden">

    @include('backend.notification')
    @include('backend.waringdelete')

    <div class="grid grid-cols-12 h-screen">
        <!-- Sidebar -->
        <div
            class="flex flex-col col-span-2 bg-gray-900 text-white p-4 h-screen overflow-y-auto scrollbar-hide shadow-lg">
            <h1 class="text-center text-2xl font-bold mb-6 uppercase tracking-widest">⚙️ Quản lý</h1>

            <div class="flex flex-col gap-2 items-center mb-6">
                <img class="rounded-full w-12 h-12" src="{{ asset('assets/image/user/' . Auth::user()->avatar) }}"
                    alt="Avatar">
                <p class="ml-3 text-lg font-semibold">{{ Auth::user()->name }}</p>
            </div>

            <nav>
                <ul class="space-y-2 text-base">
                    <!-- Quản lý sản phẩm -->
                    <li class="rounded-md" x-data="{ open: localStorage.getItem('menuOpen') === 'true' }">
                        <div class="flex items-center py-2 px-3 hover:bg-gray-700 rounded-md cursor-pointer"
                            @click="open = !open; localStorage.setItem('menuOpen', open)">
                            <span class="text-xl">📦</span>
                            <h4 class="text-white uppercase text-base ml-3">Quản lý sản phẩm</h4>
                            <span class="ml-auto transition-transform duration-300">
                                <i>▾</i>
                            </span>
                        </div>
                        <ul class="ml-9 overflow-hidden transition-all duration-300 ease-in-out" x-show="open"
                            x-transition:enter="max-h-0 opacity-0" x-transition:enter-end="max-h-40 opacity-100"
                            x-transition:leave-end="max-h-0 opacity-0" x-cloak>
                            <li><a href="{{ route('product.index') }}"
                                    class="block hover:bg-gray-700 rounded px-2 py-2">📋 Sản phẩm</a></li>
                            <li><a href="{{ route('category.index') }}"
                                    class="block hover:bg-gray-700 rounded px-2 py-2">🏷️ Danh mục</a></li>
                            <li><a href="{{ route('brand.index') }}"
                                    class="block hover:bg-gray-700 rounded px-2 py-2">🏢 Thương hiệu</a></li>
                        </ul>
                    </li>

                    <!-- Bài viết -->
                    <li class="rounded-md" x-data="{ open: localStorage.getItem('menuOpen') === 'true' }">
                        <div class="flex items-center py-2 px-3 hover:bg-gray-700 rounded-md cursor-pointer"
                            @click="open = !open; localStorage.setItem('menuOpen', open)">
                            <span class="text-xl">📰</span>
                            <h4 class="text-white uppercase text-base ml-3">Bài viết</h4>
                            <span class="ml-auto transition-transform duration-300">
                                <i>▾</i>
                            </span>
                        </div>
                        <ul class="ml-9 overflow-hidden transition-all duration-300 ease-in-out" x-show="open"
                            x-transition:enter="max-h-0 opacity-0" x-transition:enter-end="max-h-40 opacity-100"
                            x-transition:leave-end="max-h-0 opacity-0" x-cloak>
                            <li><a href="{{ route('post.index') }}"
                                    class="block hover:bg-gray-700 rounded px-2 py-2">📄 Bài viết</a></li>
                            <li><a href="{{ route('topic.index') }}"
                                    class="block hover:bg-gray-700 rounded px-2 py-2">📚 Chủ đề</a></li>
                        </ul>
                    </li>

                    <!-- Giao diện -->
                    <li class="rounded-md" x-data="{ open: localStorage.getItem('menuOpen') === 'true' }">
                        <div class="flex items-center py-2 px-3 hover:bg-gray-700 rounded-md cursor-pointer"
                            @click="open = !open; localStorage.setItem('menuOpen', open)">
                            <span class="text-xl">🎨</span>
                            <h4 class="text-white uppercase text-base ml-3">Giao diện</h4>
                            <span class="ml-auto transition-transform duration-300">
                                <i>▾</i>
                            </span>
                        </div>
                        <ul class="ml-9 overflow-hidden transition-all duration-300 ease-in-out" x-show="open"
                            x-transition:enter="max-h-0 opacity-0" x-transition:enter-end="max-h-40 opacity-100"
                            x-transition:leave-end="max-h-0 opacity-0" x-cloak>
                            <li><a href="{{ route('menu.index') }}"
                                    class="block hover:bg-gray-700 rounded px-2 py-2">📑 Menu</a></li>
                            <li><a href="{{ route('banner.index') }}"
                                    class="block hover:bg-gray-700 rounded px-2 py-2">🖼️ Banner</a></li>
                        </ul>
                    </li>

                    <li><a href="{{ route('contact.index') }}"
                            class="flex items-center px-3 py-2 hover:bg-gray-700 rounded">
                            <span class="text-xl">📬</span>
                            <span class="ml-2 uppercase">Liên hệ</span>
                        </a></li>

                    <!-- Đơn hàng -->
                    <li class="rounded-md" x-data="{ open: localStorage.getItem('menuOpen') === 'true' }">
                        <div class="flex items-center py-2 px-3 hover:bg-gray-700 rounded-md cursor-pointer"
                            @click="open = !open; localStorage.setItem('menuOpen', open)">
                            <span class="text-xl">🧾</span>
                            <h4 class="text-white uppercase text-base ml-3">Đơn hàng</h4>
                            <span class="ml-auto transition-transform duration-300">
                                <i>▾</i>
                            </span>
                        </div>
                        <ul class="ml-9 overflow-hidden transition-all duration-300 ease-in-out" x-show="open"
                            x-transition:enter="max-h-0 opacity-0" x-transition:enter-end="max-h-40 opacity-100"
                            x-transition:leave-end="max-h-0 opacity-0" x-cloak>
                            <li><a href="{{ route('order.index') }}"
                                    class="block hover:bg-gray-700 rounded px-2 py-2">📦 Danh sách đơn</a></li>
                            <li><a href="{{ route('orderDetail.index') }}"
                                    class="block hover:bg-gray-700 rounded px-2 py-2">🔍 Chi tiết đơn</a></li>
                        </ul>
                    </li>

                    <li><a href="{{ route('user.index') }}"
                            class="flex items-center px-3 py-2 hover:bg-gray-700 rounded">
                            <span class="text-xl">🧑‍💼</span>
                            <span class="ml-2 uppercase">Thành viên</span>
                        </a></li>
                </ul>
            </nav>

            <footer class="mt-auto pt-5 text-sm text-center text-gray-400">
                <div>Version 3.2.0</div>
                <div>© 2014-2025 Nguyen Ngoc Gia Bao</div>
            </footer>
        </div>

        <!-- Content -->
        <div class="col-span-10 overflow-y-auto">
            <div
                class="bg-gradient-to-r from-slate-800 to-gray-700 text-white p-5 flex justify-between items-center shadow">
                <a href="{{ route('admin.dashboard') }}" class="font-bold hover:text-orange-400 text-2xl">🏠 Trang
                    chủ</a>
                <a href="{{ route('admin.logout') }}"
                    class="bg-gray-900 text-white hover:bg-red-600 px-4 py-2 rounded">
                    🚪 Đăng xuất
                </a>
            </div>

            <div class="p-5">
                {{ $slot }}
            </div>
        </div>
    </div>

    {{ $footer ?? '' }}

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
    @include('backend.suggestion')

    <audio id="remove-sound" src="{{ asset('assets/sound/thanh-cong-1.wav') }}"></audio>

</body>

</html>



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

                // Cập nhật danh sách sản phẩm
                const newPostList = doc.querySelector('#list-ajax').innerHTML;
                document.getElementById('list-ajax').innerHTML = newPostList;

                // Cập nhật lại phân trang
                const newPagination = doc.querySelector('#pagination').innerHTML;
                document.getElementById('pagination').innerHTML = newPagination;

                // Cuộn lên đầu bài viết
                window.scrollTo({
                    top: document.getElementById('list-ajax').offsetTop - 100,
                    behavior: 'smooth'
                });

                // 🔁 Gọi lại để gán sự kiện toggle-status sau khi render lại HTML
                initToggleStatus();
            })
            .catch(error => console.error('❌ Lỗi phân trang:', error));
    }
});

</script>

{{-- Cập nhật trạng thái  --}}
<script>
    function initToggleStatus() {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        document.querySelectorAll('.toggle-status').forEach(btn => {
            btn.addEventListener('click', function() {
                const url = this.dataset.url;

                fetch(url, {
                        method: 'GET',
                        headers: {
                            'X-CSRF-TOKEN': token,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const icon = this.querySelector('i'); // lấy thẻ <i> trong thẻ <a>
                            if (icon) {
                                // Xóa các class hiện tại
                                icon.classList.remove('fa-toggle-on', 'fa-toggle-off',
                                    'text-green-500', 'text-red-500');

                                // Thêm class mới theo trạng thái
                                if (data.status) {
                                    icon.classList.add('fa-toggle-on', 'text-green-500');
                                } else {
                                    icon.classList.add('fa-toggle-off', 'text-red-500');
                                }
                            }

                            // Phát âm thanh nếu có
                            const audio = document.getElementById('remove-sound');
                            if (audio) audio.play();

                            // Thông báo thành công
                            Swal.fire({
                                icon: 'success',
                                title: 'Thành công!',
                                text: 'Đã cập nhật trạng thái',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Lỗi!',
                                text: data.message || 'Không thể cập nhật trạng thái!'
                            });
                        }

                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Lỗi hệ thống!',
                            text: 'Không kết nối được với máy chủ!'
                        });
                        console.error(error);
                    });
            });
        });
    }

    document.addEventListener('DOMContentLoaded', initToggleStatus);
</script>
