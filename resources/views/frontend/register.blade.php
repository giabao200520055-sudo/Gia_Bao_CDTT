<!DOCTYPE html>
<html lang="vi" class="bg-black text-white">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="overflow-auto ">

    @include('backend.notification')

    <!-- Nền hình ảnh + overlay tối -->
    <div class="fixed top-0 left-0 w-full h-full z-0">
        <img src="{{ asset('assets/image/banner/banner-dewalt1.webp') }}"
            class="absolute inset-0 w-full h-full object-cover object-center z-0" alt="background" />
        <div class="absolute inset-0 bg-black opacity-70"></div>
    </div>


    <!-- Form login nổi giữa màn hình -->
    <div class="  flex items-center justify-center z-10 px-4">
        <div class="w-full max-w-4xl  p-6">
            <div
                class="bg-white/10 backdrop-blur-lg rounded-2xl shadow-xl border border-white/20 flex flex-col justify-center px-6 py-10 transition-all">
                <form method="POST" action="{{ route('site.doregister') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div class="text-center">
                        <h2 class="text-3xl font-bold uppercase">Đăng kí thành viên</h2>
                        <p class="text-sm py-5 text-gray-300">Vui lòng nhập thông tin để tiếp tục</p>
                    </div>

                    <!-- Grid chia 2 cột -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <label for="name" class="text-sm font-medium text-white block">Họ tên</label>
                            <input id="name" type="text" name="name" 
                                class="w-full px-4 py-3 rounded-lg bg-white/20 text-white focus:outline-none focus:ring-2 focus:ring-pink-500" />
                            @error('name')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="space-y-3">
                            <label for="phone" class="text-sm font-medium text-white block">Số điện thoại</label>
                            <input id="phone" type="text" name="phone" 
                                class="w-full px-4 py-3 rounded-lg bg-white/20 text-white focus:outline-none focus:ring-2 focus:ring-pink-500" />
                            @error('phone')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="space-y-3">
                            <label for="email" class="text-sm font-medium text-white block">Email</label>
                            <input id="email" type="email" name="email" 
                                class="w-full px-4 py-3 rounded-lg bg-white/20 text-white focus:outline-none focus:ring-2 focus:ring-pink-500" />
                            @error('email')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="space-y-3">
                            <label for="address" class="text-sm font-medium text-white block">Địa chỉ</label>
                            <input id="address" type="text" name="address" 
                                class="w-full px-4 py-3 rounded-lg bg-white/20 text-white focus:outline-none focus:ring-2 focus:ring-pink-500" />
                        </div>

                        <div class="space-y-3">
                            <label for="avatar" class="text-sm font-medium text-white block">Ảnh đại diện</label>
                            <input type="file" name="avatar" id="avatar"
                                class="w-full cursor-pointer px-4 py-3 rounded-lg bg-white/20 text-white focus:outline-none focus:ring-2 focus:ring-pink-500" />
                            @error('avatar')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="space-y-3">
                            <label for="username" class="text-sm font-medium text-white block">Tên đăng nhập</label>
                            <input id="username" type="text" name="username" 
                                class="w-full px-4 py-3 rounded-lg bg-white/20 text-white focus:outline-none focus:ring-2 focus:ring-pink-500" />
                            @error('username')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="space-y-3">
                            <label for="password" class="text-sm font-medium text-white block">Mật khẩu</label>
                            <input id="password" type="password" name="password" 
                                class="w-full px-4 py-3 rounded-lg bg-white/20 text-white focus:outline-none focus:ring-2 focus:ring-pink-500" />
                            @error('password')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div></div> <!-- giữ lề đều hàng -->
                    </div>

                    <div>
                        <button type="submit"
                            class="w-full cursor-pointer bg-gradient-to-r from-pink-500 to-red-500 hover:brightness-110 text-white font-semibold mt-5 py-3 px-4 rounded-xl shadow-md transition duration-300">
                            Đăng ký
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>

</html>
