<x-layout-site>
    <x-slot:title>Chi tiết sản phẩm</x-slot:title>
    <x-slot:footer>
        <!-- JavaScript xử lý thêm vào giỏ hàng -->
        <script src="{{ asset('assets/js/cart.js') }}"></script>
    </x-slot:footer>
    <section class="main">
        {{-- <pre>{{ json_encode($product_item, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre> --}}

        <div class="container max-w-7xl mx-auto  py-16">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-1">

                <div class=" pl-10 ">
                    <img src="{{ asset('assets/image/product/' . $product_item->thumbnail) }}" alt="Sản phẩm"
                        class=" w-96 h-96 rounded-lg p-2  border border-green-200 shadow-sm">
                </div>


                <div class="  bg-[#f7f7f7] p-9 shadow-md">
                    <h1 class="text-2xl font-bold text-[#333f48] mb-3">
                        {{ $product_item->name }}</h1>
                    <p class="text-sm text-gray-600 mb-3">Hãng xản suất: <span class="font-semibold text-black">
                            {{ $product_item->brand_name }}</span>
                    </p>
                    <p class="text-sm text-gray-600 mb-3">Mã sản phẩm: <span
                            class="font-semibold text-black">{{ $product_item->id ?? 'Đang cập nhật...' }}</span></p>

                    <p class="text-sm text-gray-600 mb-3">Mô tả: <span class="font-semibold text-black">
                            {{ $product_item->description }}</span>
                    </p>


                    <div class="mt-4">
                        <p class="text-3xl font-bold text-red-600">
                            {{ number_format($product_item->price_sale ?? 3890000, 0, ',', '.') }}đ</p>

                        @if ($product_item->price_sale)
                            <p class="text-sm text-gray-500 mt-3">
                                Giá thị trường: <span
                                    class="line-through">{{ number_format($product_item->price_root ?? 6450000, 0, ',', '.') }}đ</span>
                                <span class="text-green-600 font-semibold">Tiết kiệm:
                                    {{ number_format(($product_item->price_root ?? 6450000) - ($product_item->price_sale ?? 3890000), 0, ',', '.') }}đ</span>
                            </p>
                        @endif

                    </div>


                    <div class="mt-3">
                        <span class="px-3 py-1 bg-red-200 text-red-700 text-xs font-semibold rounded-lg">Giảm 10%</span>
                        <span class="px-3 py-1 bg-red-200 text-red-700 text-xs font-semibold rounded-lg">Giảm 15%</span>
                        <span class="px-3 py-1 bg-red-200 text-red-700 text-xs font-semibold rounded-lg">Giảm 20%</span>
                    </div>


                    {{-- <div class="mt-5">
                        <p class="text-base font-semibold mb-3">Số lượng:</p>
                        <div class="flex items-center">
                            <!-- Nút giảm (-) -->
                            <button id="decrease"
                                class="w-10 h-10 text-xl  border-2 border-gray-300 bg-white text-[#fe5000] font-extrabold  flex items-center justify-center rounded-tl-sm rounded-bl-sm">
                                −
                            </button>


                            <input id="quantity"
                                class="w-14 h-10 text-center border-t-2 bg-white border-b-2 border-gray-300 font-bold text-[#333f48] outline-none"
                                type="text" value="1">


                            <button id="increase"
                                class="w-10 h-10 text-xl border-2 border-gray-300 bg-white text-[#fe5000] font-extrabold flex items-center justify-center rounded-tr-sm rounded-br-sm">
                                +
                            </button>
                        </div>
                    </div> --}}





                    <div class="mt-6 flex space-x-4">
                        <button
                            class=" btn-add-cart cursor-pointer  bg-orange-500 text-white font-semibold px-22 py-2 rounded-sm hover:bg-orange-600"
                            data-product_id="{{ $product_item->id }} "">
                            Thêm vào giỏ
                        </button>
                        <button
                            class="btn-buy-now cursor-pointer bg-orange-600 text-white font-semibold px-22 py-2 rounded-sm hover:bg-orange-700"
                            data-product_id="{{ $product_item->id }}">
                            Mua ngay
                        </button>



                    </div>
                </div>
            </div>

            <div class="container max-w-7xl mx-auto  py-16">
                <div class="grid grid-cols-1 md:grid-cols-2 border-t  border-t-gray-300 ">
                    <div class="pr-5 mt-10">
                        <h1 class="text-2xl font-bold text-[#333f48] mb-3"> {{ $product_item->name }}</h1>
                        <p>{{ $product_item->detail }}</p>
                    </div>

                    <div class="border-l  border-l-gray-300 pt-10 pl-5">
                        <h1 class="text-[#333f48] text-lg font-medium mb-5">Nhóm hàng thường mua</h1>
                        <div class="grid grid-cols-5 ">
                            <div class=" flex flex-col justify-center items-center gap-2">
                                <img class="w-15" src="{{ asset('assets/image/icon/icon1.webp') }}" alt="">
                                <a class="hover:text-[#fe5000]" href="">Sản phẩm mới</a>
                            </div>

                            <div class=" flex flex-col justify-center items-center gap-2">
                                <img class="w-15" src="{{ asset('assets/image/icon/icon2.webp') }}" alt="">
                                <a class="hover:text-[#fe5000]" href="">Máy điện</a>
                            </div>

                            <div class=" flex flex-col justify-center items-center gap-2">
                                <img class="w-15" src="{{ asset('assets/image/icon/icon3.webp') }}" alt="">
                                <a class="hover:text-[#fe5000]" href="">máy pin</a>
                            </div>

                            <div class=" flex flex-col justify-center items-center gap-2">
                                <img class="w-15" src="{{ asset('assets/image/icon/icon4.webp') }}" alt="">
                                <a class="hover:text-[#fe5000]" href="">Phụ kiện</a>
                            </div>

                            <div class=" flex flex-col justify-center items-center gap-2">
                                <img class="w-15" src="{{ asset('assets/image/icon/icon5.webp') }}" alt="">
                                <a class="hover:text-[#fe5000]" href="">Điện nước</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="bg-[#f7f7f7] py-5">
                <h1 class="text-3xl font-semibold text-gray-700 mb-3">Sản phẩm liên quan</h1>
                <div class="flex flex-wrap justify-center gap-8">
                    @foreach ($product_list as $product_row)
                        <x-product-card :productRow="$product_row" />
                    @endforeach

                </div>
            </div>
        </div>
    </section>
</x-layout-site>
