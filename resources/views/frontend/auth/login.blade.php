<!DOCTYPE html>
<html lang="vi" class="bg-black text-white">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="overflow-hidden">

    @include('backend.notification')

    <!-- Nền hình ảnh + overlay tối -->
    <div class="fixed top-0 left-0 w-full h-full z-0">
        <img src="{{ asset('assets/image/banner/banner-dewalt2.webp') }}"
            class="absolute inset-0 w-full h-full object-cover object-center z-0" alt="background" />
        <div class="absolute inset-0 bg-black opacity-70"></div>
    </div>


    <!-- Form login nổi giữa màn hình -->
    <div class="fixed top-0 left-0 w-full h-full flex items-center justify-center z-10">
        <div class="w-full max-w-md p-6">
           

            <div
                class="bg-white/10 backdrop-blur-lg rounded-2xl shadow-xl border border-white/20 min-h-[500px] flex flex-col justify-center px-6 py-10 transition-all">
                <form method="POST" action="{{ route('site.dologin') }}" class="space-y-6">
                    @csrf

                    {{-- Để khi submit login, form tự gửi back_to theo luôn. --}}
                    <input type="hidden" name="back_to" value="{{ request('back_to') }}">


                    <div class="text-center">
                        <h2 class="text-3xl font-bold uppercase">Đăng nhập</h2>
                        <p class="text-sm py-5 text-gray-300">Vui lòng nhập thông tin để tiếp tục</p>
                    </div>

                    

                    <div class="space-y-3">
                        <label for="username" class="text-sm font-medium text-white block">Tên đăng nhập hoặc
                            email</label>
                        <input id="username" type="text" name="username" required
                            class="w-full px-4 py-3 rounded-lg bg-white/20 text-white placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-pink-500" />
                    </div>

                    <div class="space-y-3">
                        <label for="password" class="text-sm font-medium text-white block">Mật khẩu</label>
                        <input id="password" type="password" name="password" required
                            class="w-full px-4 py-3 rounded-lg bg-white/20 text-white placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-pink-500" />
                    </div>

                    <div>
                        <button type="submit"
                            class="w-full cursor-pointer bg-gradient-to-r from-pink-500 to-red-500 hover:brightness-110 text-white font-semibold mt-5 py-3 px-4 rounded-xl shadow-md transition duration-300">
                            Đăng nhập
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
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const backTo = localStorage.getItem("backTo");
        if (backTo) {
            // Nếu tồn tại thì tạo input hidden để submit kèm
            const form = document.querySelector("form");
            const input = document.createElement("input");
            input.type = "hidden";
            input.name = "back_to";
            input.value = backTo;
            form.appendChild(input);

            // Xóa khỏi localStorage sau khi gắn vào form
            localStorage.removeItem("backTo");
        }
    });
</script>
