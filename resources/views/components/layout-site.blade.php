<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Shop Evol' }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    {{-- GSAP --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <link rel="stylesheet" href="{{ asset('assets/css/banner.css') }}">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.css" />


    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{ $header ?? '' }}
</head>

<body>

    <style>
        .toast {
            font-size: 16px !important;
            font-weight: bold;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.2);
            border-left: 6px solid #ff5722;
            /* backdrop-filter: brightness(105%) contrast(105%);
            transition: all 0.3s ease-in-out; */
        }


        .toast-success {
            background-color: #004420 !important;

            color: #fff !important;
        }

        .toast-error {
            background-color: #e53e3e !important;

            color: #fff !important;
        }

        .toast-info {
            background-color: #3182ce !important;

            color: #fff !important;
        }

        .toast-warning {
            background-color: #dd6b20 !important;

            color: #fff !important;
        }
    </style>



    <section class="header ">

        {{-- <pre>@json(session('user'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)</pre> --}}
        {{-- @if (Auth::check())
            <p>ID: {{ Auth::user()->id }}</p>
            <p>Tên: {{ Auth::user()->name }}</p>
            <p>Email: {{ Auth::user()->email }}</p>
            <p>Phone: {{ Auth::user()->phone }}</p>
            <p>Địa chỉ: {{ Auth::user()->address }}</p>
            <p>Avatar: {{ Auth::user()->avatar }}</p>
        @endif --}}


        <div class=" grid grid-cols-1  md:grid-cols-2 h-auto py-1 items-center bg-[#fe5000] text-base text-white">
            <div class=" border-r border-white text-center md:text-right pr-3"> <strong>Giảm 5%</strong> cho tất cả đơn
                hàng
            </div>
            <div class=" pl-3 text-center md:text-left"> <strong>Miễn phí vận chuyển</strong> đơn hàng <strong>trên
                    5tr</strong>
            </div>
        </div>







        <div class="container max-w-7xl mt-8  mx-auto">
            <div class="flex items-center">
                <div class="basis-2/12 ">
                    <a href="">
                        <img src="{{ asset('assets/image/logo/logo.webp') }} " class="w-36" alt="">
                    </a>
                </div>



                <div class="basis-3/12 pl-5 hidden md:block">
                    <div class="relative w-96">
                        <input type="text" id="searchInput" placeholder="Tìm sản phẩm..."
                            class="w-full border border-gray-300 rounded-md py-2 pl-4 pr-10 focus:outline-none focus:ring-2 focus:ring-[#fe5000]"
                            oninput="searchProduct()">


                        <button class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-600">
                            <i class="fa-solid fa-magnifying-glass text-lg"></i>
                        </button>

                        <!-- Kết quả gợi ý -->
                        <div id="suggestionList"
                            class="absolute bg-white w-full border border-gray-300 rounded-md mt-2 hidden shadow-lg z-50">
                            <!-- Sản phẩm gợi ý sẽ render ra đây -->
                        </div>
                    </div>


                </div>
                <div class="basis-7/12 flex justify-end">
                    <div class="flex items-center space-x-8">


                        <!-- Icon Người dùng -->
                        <div class="relative group ">
                            <div class="w-full h-full">
                                @if (Auth::check() && Auth::user()->avatar)
                                    <img class="w-12 h-12 rounded-full object-cover z-10 cursor-pointer hover:scale-110"
                                        src="{{ asset('assets/image/user/' . Auth::user()->avatar) }}" alt="Avatar">
                                @else
                                    <img class="w-10 h-10 rounded-full object-cover z-10 cursor-pointer hover:scale-110"
                                        src="{{ asset('assets/image/icon/user.png') }}" alt="User Icon">
                                @endif
                            </div>

                            <!-- Dropdown -->
                            <div
                                class="absolute top-12 -right-20 w-48 bg-white text-gray-700 shadow-lg rounded-md opacity-0 invisible group-hover:visible group-hover:opacity-100 transition-all duration-200 z-50">
                                @if (Auth::check())
                                    <a href="{{ route('site.info') }}"
                                        class="block px-4 py-2 hover:bg-orange-500 hover:text-white">Thông tin người
                                        dùng</a>

                                    <a href="{{ route('site.logout') }}"
                                        class="block px-4 py-2 hover:bg-orange-500 hover:text-white">Đăng xuất</a>
                                @else
                                    <a href="javascript:void(0);" onclick="goToLogin()"
                                        class="block px-4 py-2 hover:bg-orange-500 hover:text-white">Đăng nhập</a>

                                    <a href="{{ route('site.register') }}"
                                        class="block px-4 py-2 hover:bg-orange-500 hover:text-white">Đăng ký</a>
                                @endif
                            </div>
                        </div>


                        <!-- Icon Tim -->
                        <div class="relative">
                            <img class="w-9 h-9 cursor-pointer hover:scale-110"
                                src="{{ asset('assets/image/icon/gem.png') }}" alt="">
                            <span
                                class="absolute -top-4 -right-4 bg-[#fe5000] text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full">0</span>
                        </div>


                        <!-- Icon Giỏ hàng (có cập nhật ajax) -->
                        <!-- Icon Giỏ hàng -->
                        <a href="{{ route('site.cart') }}">
                            <div class="relative">
                                <img class="w-9 h-9 cursor-pointer hover:scale-110"
                                    src="{{ asset('assets/image/icon/add-to-cart.png') }}" alt="">
                                <span id="cart-count"
                                    class="cart-count absolute -top-4 -right-4 bg-[#fe5000] text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full">
                                    {{ session('cart') ? array_sum(array_column(session('cart'), 'qty')) : 0 }}
                                </span>

                            </div>
                        </a>



                    </div>

                </div>

            </div>



        </div>

        <div class="container max-w-7xl py-5   mx-auto">

            <x-main-menu />

        </div>


    </section>

    {{ $slot }}

    <section class="footer bg-[#1a1a1a] h-[390px] text-white py-5 mt-5">
        <div class="container mx-auto max-w-7xl mt-8 grid grid-cols-1 md:grid-cols-4 gap-8">

            <div class="">
                <img class="w-48 rounded-lg" src="{{ asset('assets/image/logo/logo2.webp') }}" alt="">
                <p class="mt-4 text-3xl text-gray-300">Siêu thị dụng cụ cầm tay số&nbsp1 Việt Nam</p>
            </div>


            <div>
                <h3 class="text-lg font-bold mb-3">Bạn cần hỗ trợ</h3>

                <a class=" text-2xl font-bold text-white hover:text-[#fe5000] hover:underline" href="tel:1900 6750">1900
                    6750</a>
                <p class="mt-2 text-gray-300">
                    <span class="font-bold">Địa chỉ:</span> 70 Lu Gia, Ward 15, District 11, Ho Chi Minh City
                </p>
                <p class="mt-2 text-gray-300 ">
                    <span class="  font-bold ">Email:</span> <a class="mt-2 text-gray-300 hover:text-[#fe5000]"
                        href="mailto:vinhsonnguyen1998@gmail.com">giabao@gmail.com</a>
                </p>

                <!-- Mạng xã hội -->
                <div class="flex space-x-4 mt-3">
                    <i class="fa-brands fa-facebook text-xl"></i>
                    <i class="fa-brands fa-twitter text-xl"></i>
                    <i class="fa-brands fa-youtube text-xl"></i>
                    <i class="fa-brands fa-instagram text-xl"></i>
                </div>
                <!-- Phương thức thanh toán -->
                <div class=" mt-3">
                    <img class="w-64" src="{{ asset('assets/image/footer/footer1.webp') }}" alt="Stripe">

                </div>
            </div>


            <div>
                <h3 class="text-lg font-bold mb-3">Dành cho khách hàng</h3>

                <x-footer-menu />

               
            </div>



            <div>
                <h3 class="text-lg font-bold mb-3">Hỗ trợ khách hàng</h3>
                <ul class="text-gray-300 space-y-2">
                    <li><a href="#" class="hover:text-[#fe5000]">Trang chủ</a></li>
                    <li><a href="#" class="hover:text-[#fe5000]">Giới thiệu</a></li>
                    <li><a href="#" class="hover:text-[#fe5000]">Danh mục</a></li>
                    <li><a href="#" class="hover:text-[#fe5000]">Tin tức</a></li>
                    <li><a href="{{ route('site.contact') }}" class="hover:text-[#fe5000]">Liên hệ</a></li>
                    <li><a href="#" class="hover:text-[#fe5000]">Hướng dẫn sử dụng</a></li>
                </ul>
            </div>
        </div>

        <!-- Copyright -->
        <div class="mt-10 text-center text-gray-400 text-sm">
            © Bản quyền thuộc về Nguyễn Ngọc Gia Bảo
        </div>

        <!-- Chat & Contact Icons -->
        <div class="fixed bottom-10 right-0 space-y-3">
            <a href="#" class=" w-12 h-12 bg-red-500 rounded-full flex items-center justify-center shadow-lg">
                <i class="fa-solid fa-phone text-white"></i>
            </a>
            <a href="{{ route('site.chatbot') }}"
                class=" w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center shadow-lg">
                <i class="fa-brands fa-facebook-messenger text-white"></i>
            </a>

            <a href="#" class=" w-12 h-12 bg-green-400 rounded-full flex items-center justify-center shadow-lg">
                <i class="fa-solid fa-envelope text-white"></i>
            </a>
            <a href="{{ route('site.contact') }}"
                class=" w-12 h-12 bg-yellow-500 rounded-full flex items-center justify-center shadow-lg">
                <i class="fa-solid fa-location-dot text-white"></i>
            </a>
        </div>
    </section>

    {{ $footer ?? '' }}



    @include('frontend.thongbaotoast')

    <script>
        const addToCartSound = new Audio('{{ asset('assets/sound/add-to-cart.wav') }}');

        document.addEventListener('DOMContentLoaded', function() {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Nút thêm vào giỏ
            document.querySelectorAll('.btn-add-cart').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.dataset.product_id;

                    fetch('{{ route('site.add_to_cart') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token
                            },
                            body: JSON.stringify({
                                product_id: productId,
                                qty: 1
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            addToCartSound.play(); // Phát âm thanh
                            fetch('{{ route('site.cart.total_qty') }}')
                                .then(res => res.json())
                                .then(cartData => {
                                    document.getElementById('cart-count').innerText =
                                        cartData.total_qty;
                                    toastr.success('Đã thêm vào giỏ hàng');
                                });
                        })
                        .catch(error => {
                            alert('Lỗi khi thêm vào giỏ hàng');
                            console.error(error);
                        });
                });
            });

            // Nút mua ngay
            document.querySelectorAll('.btn-buy-now').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.dataset.product_id;

                    fetch('{{ route('site.add_to_cart') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token
                            },
                            body: JSON.stringify({
                                product_id: productId,
                                qty: 1
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            console.log(data); // debug thử kết quả

                            if (data.success) {
                                // chuyển trang sau khi thêm giỏ hàng thành công
                                toastr.success('Đã thêm vào giỏ hàng');
                                window.location.href = "{{ route('site.cart') }}";

                            } else {
                                alert('Thêm giỏ hàng thất bại');
                            }
                        })
                        .catch(error => {
                            alert('Có lỗi xảy ra khi thêm sản phẩm');
                            console.error(error);
                        });
                });
            });

        });


        // / Tìm kiếm sản phẩm
        let timer;

        async function searchProduct() {
            clearTimeout(timer);
            timer = setTimeout(async () => {
                const keyword = document.getElementById('searchInput').value.trim();
                const suggestionBox = document.getElementById('suggestionList');

                if (!keyword) {
                    suggestionBox.classList.add('hidden');
                    suggestionBox.innerHTML = '';
                    return;
                }

                try {
                    const response = await fetch('{{ route('site.search') }}?keyword=' +
                        encodeURIComponent(keyword));
                    const products = await response.json();
                    console.log(products); 

                    if (products.length > 0) {
                        let html = products.map(product => {
                            const priceSale = product.price_sale ?? 0;
                            const priceRoot = product.price_root ?? 0;

                            return `
                        <a href="{{ url('product') }}/${product.slug}" class="flex items-center p-2 hover:bg-gray-100">

                           <img src="{{ asset('assets/image/product/') }}/${product.thumbnail}" class="w-15 h-12 object-cover rounded mr-3" alt="${product.name}">


                            <div>
                                <p class="font-medium text-sm">${product.name}</p>
                                <div class="flex items-center gap-2">
                                    ${
                                        priceSale > 0
                                        ? `<span class="text-red-500 text-xs">${priceSale.toLocaleString()}₫</span>
                                                               <span class="text-gray-400 line-through text-xs">${priceRoot.toLocaleString()}₫</span>`
                                        : `<span class="text-red-500 text-xs">${priceRoot.toLocaleString()}₫</span>`
                                    }
                                </div>
                            </div>
                        </a>
                    `;
                        }).join('');

                        suggestionBox.innerHTML = html;
                        suggestionBox.classList.remove('hidden');
                    } else {
                        suggestionBox.innerHTML =
                            `<p class="p-2 text-gray-500 text-sm p-2">Không tìm thấy sản phẩm</p>`;
                        suggestionBox.classList.remove('hidden');
                    }
                } catch (error) {
                    console.error('❌ Lỗi tìm kiếm:', error);
                }
            }, 300); // chờ 300ms sau khi ngưng gõ
        }


        function goToLogin() {
            const currentUrl = encodeURIComponent(window.location.href);
            window.location.href = "{{ route('site.login') }}" + "?back_to=" + currentUrl;
        }
    </script>







</body>

</html>
