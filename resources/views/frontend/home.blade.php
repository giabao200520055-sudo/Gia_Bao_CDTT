<x-layout-site>
    <x-slot:title>Trang chủ</x-slot:title>
    <x-slot:footer>
        <!-- Import file banner.js -->
        <script src="{{ asset('assets/js/banner.js') }}"></script>

        <!-- Import file flash_sale.js -->
        <script src="{{ asset('assets/js/flash_sale.js') }}"></script>
    </x-slot:footer>

    <section class="main">

        {{-- BANNER --}}
        <section class="banner mb-5">
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    @foreach ($list_banner as $item)
                        <div class="swiper-slide">
                            <img src="{{ asset('assets/image/banner/' . $item->image) }}" class="w-full h-[470px]"
                                alt="Slide 1">
                        </div>
                    @endforeach
                   

                </div>

                <!-- Nút điều hướng -->
                <div class="swiper-button-next "></div>
                <div class="swiper-button-prev"></div>

                <!-- Pagination (dấu chấm dưới slider) -->
                <div class="swiper-pagination"></div>
            </div>



        </section>

        <section class="service-information hidden md:block">
            <div class="container max-w-7xl mx-auto py-6">
                <div class="grid grid-cols-4 gap-6 text-center">
                    <!-- Miễn phí vận chuyển -->
                    <div class="flex items-center space-x-4 transition-transform duration-600 hover:scale-110 ">
                        <i class="fa-solid fa-truck text-[#fe5000] text-5xl"></i>
                        <div class="text-left">
                            <h3 class="text-lg font-bold text-gray-800">Miễn phí vận chuyển</h3>
                            <p class="text-gray-500 text-sm">Evo Tools miễn phí vận chuyển với đơn hàng trên 350.000đ
                            </p>
                        </div>
                    </div>

                    <!-- Đổi trả trong vòng 7 ngày -->
                    <div class="flex items-center space-x-4 transition-transform duration-600 hover:scale-110">
                        <i class="fa-solid fa-rotate-left text-[#fe5000] text-5xl"></i>
                        <div class="text-left">
                            <h3 class="text-lg font-bold text-gray-800">Đổi trả trong vòng 7 ngày</h3>
                            <p class="text-gray-500 text-sm">Lỗi là đổi mới trong 1 tháng tận nhà.</p>
                        </div>
                    </div>

                    <!-- Bảo hành chính hãng -->
                    <div class="flex items-center space-x-4 transition-transform duration-600 hover:scale-110">
                        <i class="fa-solid fa-shield-halved text-[#fe5000] text-5xl"></i>
                        <div class="text-left">
                            <h3 class="text-lg font-bold text-gray-800">Bảo hành chính hãng</h3>
                            <p class="text-gray-500 text-sm">Bảo hành chính hãng sản phẩm, có người đến tận nhà</p>
                        </div>
                    </div>

                    <!-- Phương thức thanh toán -->
                    <div class="flex items-center space-x-4 transition-transform duration-600 hover:scale-110">
                        <i class="fa-solid fa-credit-card text-[#fe5000] text-5xl"></i>
                        <div class="text-left">
                            <h3 class="text-lg font-bold text-gray-800">Phương thức thanh toán</h3>
                            <p class="text-gray-500 text-sm">Hỗ trợ thanh toán qua thẻ: Vietcombank, Techcombank,
                                BIDV,...
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </section>

        <section class="flash-sale ">

            <h1 class="text-center text-3xl font-semibold text-gray-700">Giá sốc cuối tuần</h1>


            <div class="relative  h-[500px] my-5 flex justify-center items-center">
                <!-- Ảnh nền -->
                <div style="background-image: url('https://bizweb.dktcdn.net/100/418/839/themes/808559/assets/feature_banner.jpg?1727836214448');"
                    class="absolute inset-0 bg-cover bg-center bg-no-repeat">
                </div>

                <!-- Overlay làm tối ảnh -->
                <div class="absolute inset-0 bg-black opacity-70"></div>

                <!-- Nội dung sản phẩm (không bị ảnh hưởng bởi overlay) -->
                <div class="relative z-10 container max-w-7xl mx-auto py-6">
                    <!-- Sản phẩm -->
                    {{-- <div class="grid grid-cols-2 md:grid-cols-4  justify-center gap-8">
                        <div class="bg-white w-72 p-3 h-[410px] border border-gray-200 flex flex-col justify-between">
                            <div>
                                <span
                                    class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded mb-2 inline-block">
                                    49% OFF
                                </span>
                                <a href="{{ route('site.product_detail', ['slug' => 'san-pham-mau']) }}">
                                    <img class="w-64 mx-auto transition-transform duration-500 ease-in-out transform hover:scale-110"
                                        src="{{ asset('assets/image/product/sanpham1.webp') }}" alt="">
                                </a>





                            </div>

                            <!-- Phần nội dung luôn sát đáy -->
                            <div>
                                <p class="font-medium mt-2">Máy cưa cầm tay 18V DeWalt DCS391N-KR</p>
                                <div class="flex justify-between mt-3">
                                    <p class="font-bold text-red-600">{{ number_format(3890000, 0, ',', '.') }}₫</p>
                                    <p class="text-gray-400 line-through">{{ number_format(7110000, 0, ',', '.') }}₫
                                    </p>
                                    <i class="fa-solid fa-bag-shopping text-2xl text-gray-600 hover:text-[#fe5000]"></i>
                                </div>
                            </div>
                        </div>


                        <div class="bg-white w-72 p-3 h-[410px] border border-gray-200 flex flex-col justify-between">
                            <div>
                                <span
                                    class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded mb-2 inline-block">
                                    49% OFF
                                </span>
                                <img class="w-64 mx-auto transition-transform duration-500 ease-in-out transform hover:scale-110"
                                    src="{{ asset('assets/image/product/sanpham1.webp') }}" alt="">
                            </div>

                            <!-- Phần nội dung luôn sát đáy -->
                            <div>
                                <p class="font-medium mt-2">Máy cưa cầm tay 18V DeWalt DCS391N-KR</p>
                                <div class="flex justify-between mt-3">
                                    <p class="font-bold text-red-600">{{ number_format(3890000, 0, ',', '.') }}₫</p>
                                    <p class="text-gray-400 line-through">{{ number_format(7110000, 0, ',', '.') }}₫
                                    </p>
                                    <i class="fa-solid fa-bag-shopping text-2xl text-gray-600 hover:text-[#fe5000]"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white w-72 p-3 h-[410px] border border-gray-200 flex flex-col justify-between">
                            <div>
                                <span
                                    class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded mb-2 inline-block">
                                    49% OFF
                                </span>
                                <img class="w-64 mx-auto transition-transform duration-500 ease-in-out transform hover:scale-110"
                                    src="{{ asset('assets/image/product/sanpham1.webp') }}" alt="">
                            </div>

                            <!-- Phần nội dung luôn sát đáy -->
                            <div>
                                <p class="font-medium mt-2">Máy cưa cầm tay 18V DeWalt DCS391N-KR</p>
                                <div class="flex justify-between mt-3">
                                    <p class="font-bold text-red-600">{{ number_format(3890000, 0, ',', '.') }}₫</p>
                                    <p class="text-gray-400 line-through">{{ number_format(7110000, 0, ',', '.') }}₫
                                    </p>
                                    <i class="fa-solid fa-bag-shopping text-2xl text-gray-600 hover:text-[#fe5000]"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white w-72 p-3 h-[410px] border border-gray-200 flex flex-col justify-between">
                            <div>
                                <span
                                    class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded mb-2 inline-block">
                                    49% OFF
                                </span>
                                <img class="w-64 mx-auto transition-transform duration-500 ease-in-out transform hover:scale-110"
                                    src="{{ asset('assets/image/product/sanpham1.webp') }}" alt="">
                            </div>

                            <!-- Phần nội dung luôn sát đáy -->
                            <div>
                                <p class="font-medium mt-2">Máy cưa cầm tay 18V DeWalt DCS391N-KR</p>
                                <div class="flex justify-between mt-3">
                                    <p class="font-bold text-red-600">{{ number_format(3890000, 0, ',', '.') }}₫</p>
                                    <p class="text-gray-400 line-through">{{ number_format(7110000, 0, ',', '.') }}₫
                                    </p>
                                    <i class="fa-solid fa-bag-shopping text-2xl text-gray-600 hover:text-[#fe5000]"></i>
                                </div>
                            </div>
                        </div>





                    </div> --}}
                    <x-flash-sale />
                </div>
            </div>

        </section>

        <section class="advertisement">

            <div class="container max-w-7xl my-8  mx-auto ">
                <div class="flex space-x-2">
                    <img class="w-1/2 object-cover"
                        src="{{ asset('assets/image/advertisement/feature_banner_1.webp') }}" alt="">
                    <img class="w-1/2 object-cover"
                        src="{{ asset('assets/image/advertisement/feature_banner_2.webp') }}" alt="">

                </div>
            </div>
        </section>

        <section class="product_new bg-[#fafafa]">
            <div class="container max-w-7xl mt-8  mx-auto">


                <x-product-new />

            </div>


        </section>

        <section class="Quang_Cao_2">
            <div class="container max-w-7xl mt-8  mx-auto">
                <img src="{{ asset('assets/image/advertisement/feature_banner_0.webp') }}" alt="">
            </div>
        </section>

        <section class="product_sale bg-[#fafafa]">
            <div class="container max-w-7xl mt-8  mx-auto">

                <x-product-sale />

            </div>
        </section>

        <section class="product_by_category bg-[#fafafa]">
            <div class="container max-w-7xl mt-8  mx-auto">

                <x-product-by-category />

            </div>
        </section>

        <x-tin-tuc />

    </section>



</x-layout-site>
