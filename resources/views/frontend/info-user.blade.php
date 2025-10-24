<x-layout-site>
    <x-slot:title>Thông tin tài khoản</x-slot:title>

    <section class="main">
        <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-lg mt-10">
            <h1 class="text-3xl font-bold text-center text-gray-800 mb-8">Thông tin tài khoản</h1>

            <div class="flex flex-col items-center space-y-6">
                <!-- Avatar -->
                <div class="w-32 h-32">
                    @if ($user->avatar)
                        <img src="{{ asset('assets/image/user/' . $user->avatar) }}" 
                             alt="Avatar" 
                             class="w-full h-full rounded-full object-cover shadow-md">
                    @else
                        <img src="{{ asset('assets/image/icon/user.png') }}" 
                             alt="User Default" 
                             class="w-full h-full rounded-full object-cover shadow-md">
                    @endif
                </div>

                <!-- Thông tin cá nhân -->
                <div class="w-full">
                    <div class="mb-4">
                        <span class="font-bold text-gray-700">Tên: </span>
                        <span class="text-gray-600">{{ $user->name }}</span>
                    </div>
                    <div class="mb-4">
                        <span class="font-bold text-gray-700">Email: </span>
                        <span class="text-gray-600">{{ $user->email }}</span>
                    </div>
                    <div class="mb-4">
                        <span class="font-bold text-gray-700">Số điện thoại: </span>
                        <span class="text-gray-600">
                            {{ $user->phone ? $user->phone : 'Chưa cập nhật' }}
                        </span>
                    </div>
                    <div class="mb-4">
                        <span class="font-bold text-gray-700">Địa chỉ: </span>
                        <span class="text-gray-600">
                            {{ $user->address ? $user->address : 'Chưa cập nhật' }}
                        </span>
                    </div>
                </div>

                <!-- Các nút chức năng -->
                <div class="flex gap-4 mt-6">
                    <a href="{{ route('site.home') }}" 
                       class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-full font-semibold transition">
                        🏠 Về trang chủ
                    </a>
                    <a href="{{ route('site.logout') }}" 
                       class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-full font-semibold transition">
                        🚪 Đăng xuất
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layout-site>
