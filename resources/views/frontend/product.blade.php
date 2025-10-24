<x-layout-site>
    <x-slot:title>Tất cả sản phẩm</x-slot:title>
    <section class="main">
        {{-- <pre>{{ json_encode($product_list, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre> --}}

        <section class="advertisement">

            <div class="container max-w-7xl my-8  mx-auto ">
                <div class="flex space-x-2">
                    <img class="w-1/2 object-cover" src="{{ asset('assets/image/advertisement/feature_banner_1.webp') }}"
                        alt="">
                    <img class="w-1/2 object-cover" src="{{ asset('assets/image/advertisement/feature_banner_2.webp') }}"
                        alt="">

                </div>
            </div>
        </section>

        <section class="product_all bg-[#fafafa]">
            <div class="container max-w-7xl mt-8 mx-auto">
                <h1 class="text-3xl font-semibold text-gray-700 my-5">Tất cả sản phẩm</h1>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

                  
                    <div class="col-span-1 space-y-6">
                        <!-- Danh mục -->
                        <x-category-list />

                        <!-- Thương hiệu -->
                        <x-brand-list />

                        <!-- Bộ lọc giá -->
                        <div>
                            <h2 class="font-bold text-lg text-red-600 uppercase mb-2">Khoảng giá</h2>
                            <input type="range" min="0" max="50000000" step="100000" value="50000000"
                                id="price-range" class="w-60 ">
                            <p class="mt-2 font-semibold"> <span id="price-value">10.000.000</span>đ</p>
                        </div>

                    </div>

                   
                    <div class="col-span-3 space-y-6"  id="product-list-wrapper">
                        <div id="product-list" class="col-span-3 grid md:grid-cols-3 sm:grid-cols-2 gap-5">
                            @foreach ($product_list as $product_row)
                                <x-product-card :productRow="$product_row" />
                            @endforeach
                        </div>

                        <div class="flex justify-center py-3" id="pagination-links">
                            {{ $product_list->links() }}
                        </div>
                    </div>



                </div>
            </div>
        </section>


       

        <section class="banner_quangcao">
            <div class="container max-w-7xl   mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-5">
                    <!-- Card 1 -->
                    <div class=" col-span-2 relative rounded-lg overflow-hidden ">
                        <img src="{{ asset('assets/image/advertisement/quangcao1.webp') }}" alt="Nikawa"
                            class=" h-64 w-full object-cover">
                        <div class="absolute inset-0 text-white text-lg font-bold flex flex-col justify-center  p-3 ">
                            <p class="text-4xl leading-12">Nikawa</p>
                            <p class="text-4xl leading-12">Hàng thật giá chất</p>
                            <p class=" leading-12">Mua ngay</p>
                        </div>

                    </div>

                    <!-- Card 2 -->
                    <div class="relative rounded-lg overflow-hidden">
                        <img src="{{ asset('assets/image/advertisement/quangcao2.webp') }}" alt="Thang nhôm"
                            class="w-full h-64 object-cover">
                        <div class="absolute inset-0 text-white text-lg font-bold flex flex-col justify-center  p-3 ">
                            <p class="text-4xl leading-12">Ghế xếp</p>
                            <p class="text-4xl leading-12">Thang nhôm</p>
                            <p class=" leading-12">Mua ngay</p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="relative rounded-lg overflow-hidden">
                        <img src="{{ asset('assets/image/advertisement/quangcao3.webp') }}" alt="Máy cắt"
                            class="w-full h-64 object-cover">
                        <div class="absolute inset-0 text-white text-lg font-bold flex flex-col justify-center  p-3 ">
                            <p class="text-4xl leading-12">Máy mài</p>
                            <p class="text-4xl leading-12">Máy cắt</p>
                            <p class=" leading-12">Mua ngay</p>
                        </div>
                    </div>
                </div>
            </div>


        </section>
    </section>
</x-layout-site>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>
    function fetchProducts() {
        let categories = [];
        $('.category-checkbox:checked').each(function() {
            categories.push($(this).val());
        });

        let brands = [];
        $('.brand-checkbox:checked').each(function() {
            brands.push($(this).val());
        });

        let maxPrice = $('#price-range').val();

        $.ajax({
            url: '{{ route('site.product') }}',
            type: 'GET',
            data: {
                category_slugs: categories.join(','),
                brand_slugs: brands.join(','),
                max_price: maxPrice
            },
            success: function(response) {
                const html = $(response).find('#product-list-wrapper').html();
                $('#product-list-wrapper').html(html);
                window.history.pushState({}, '', '?category_slugs=' + categories.join(',') +
                    '&brand_slugs=' + brands.join(',') + '&max_price=' + maxPrice);
            },
            error: function() {
                alert('Tải sản phẩm thất bại!');
            }
        });
    }

    $(document).ready(function() {
        $('.category-checkbox, .brand-checkbox').on('change', fetchProducts);
        $('#price-range').on('change', fetchProducts);

        // Phân trang Ajax
        $(document).on('click', '#pagination-links a', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            $.get(url, function(response) {
                const html = $(response).find('#product-list-wrapper').html();
                $('#product-list-wrapper').html(html);
                window.history.pushState({}, '', url);
            });
        });
    });
</script>


{{-- Format giá tiền --}}
<script>
    $('#price-range').on('input', function() {
        $('#price-value').text(Number($(this).val()).toLocaleString());
    });
</script>
