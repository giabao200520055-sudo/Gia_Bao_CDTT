<!DOCTYPE html>
<html lang="en" class="bg-black text-white">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])


</head>

<body class="bg-black overflow-hidden">
    @include('backend.notification')
    <!-- NỀN animation -->
    <canvas id="test" class="fixed top-0 left-0 w-full h-full z-0"></canvas>

    <!-- FORM chính -->
    <div class="fixed top-0 left-0 w-full h-full flex items-center justify-center z-10">
        <div class="w-full max-w-md p-6">
            <div
                class="bg-white/10 backdrop-blur-lg  rounded-2xl shadow-xl border border-white/20 transition-all min-h-[500px] flex flex-col justify-center px-6 py-10">
                <form method="POST" action="{{ route('admin.dologin') }}" class="space-y-6">
                    @csrf
                    <div class="text-center">
                        <h2 class="text-3xl font-bold uppercase">Đăng nhập hệ thống</h2>
                        <p class="text-sm py-5 text-gray-300">Vui lòng nhập thông tin để tiếp tục</p>
                    </div>

                    <!-- Tài khoản -->
                    <div class="space-y-3">
                        <label for="username" class="text-sm font-medium text-white block">Tên đăng nhập hoặc
                            email</label>
                        <input id="username" type="text" name="username" required "
                            class="w-full px-4 py-3 rounded-lg bg-white/20 text-white placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-pink-500" />
                    </div>

                    <!-- Mật khẩu -->
                    <div class="space-y-3">
                        <label for="password" class="text-sm font-medium text-white block">Mật khẩu</label>
                        <input id="password" type="password" name="password" required 
                            class="w-full px-4 py-3 rounded-lg bg-white/20 text-white placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-pink-500" />
                    </div>

                    <!-- Nút -->
                    <div>
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-pink-500 to-red-500 hover:brightness-110 text-white font-semibold mt-5 py-3 px-4 rounded-xl shadow-md transition duration-300">
                            Đăng nhập
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

      <!-- SweetAlert2 CDN -->
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

      @stack('scripts')
</body>


</html>


<!-- Script canvas hiệu ứng -->
<script>
    const w = window.innerWidth,
        h = window.innerHeight,
        canvas = document.getElementById('test'),
        ctx = canvas.getContext('2d'),
        rate = 60,
        arc = 100,
        size = 7,
        speed = 20,
        colors = ['red', '#f57900', 'yellow', '#ce5c00', '#5c3566'];

    let time = 0,
        parts = [],
        mouse = {
            x: 0,
            y: 0
        };

    canvas.width = w;
    canvas.height = h;

    for (let i = 0; i < arc; i++) {
        parts.push({
            x: Math.random() * w,
            y: Math.random() * h,
            toX: Math.random() * 5 - 1,
            toY: Math.random() * 2 - 1,
            c: colors[Math.floor(Math.random() * colors.length)],
            size: Math.random() * size,
        });
    }

    canvas.addEventListener('mousemove', function(e) {
        mouse.x = e.layerX;
        mouse.y = e.layerY;
    });

    function DistanceBetween(p1, p2) {
        const dx = p2.x - p1.x;
        const dy = p2.y - p1.y;
        return Math.sqrt(dx * dx + dy * dy);
    }

    function particles() {
        ctx.clearRect(0, 0, w, h);

        for (let i = 0; i < arc; i++) {
            const li = parts[i];
            let distanceFactor = DistanceBetween(mouse, li);
            distanceFactor = Math.max(Math.min(15 - distanceFactor / 10, 10), 1);

            ctx.beginPath();
            ctx.arc(li.x, li.y, li.size * distanceFactor, 0, Math.PI * 2, false);
            ctx.fillStyle = li.c;
            ctx.strokeStyle = li.c;
            i % 2 === 0 ? ctx.stroke() : ctx.fill();

            li.x += li.toX * (time * 0.05);
            li.y += li.toY * (time * 0.05);

            if (li.x > w) li.x = 0;
            if (li.y > h) li.y = 0;
            if (li.x < 0) li.x = w;
            if (li.y < 0) li.y = h;
        }

        if (time < speed) time++;
        setTimeout(particles, 1000 / rate);
    }

    particles();
</script>
