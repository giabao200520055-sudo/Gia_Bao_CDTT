



<div class=" container max-w-7xl mx-auto py-6">
    <h1 class="mb-3 text-3xl">
        <strong class="border-b-2 border-[#c12e37]">Sản phẩm mới</strong>
    </h1>
    <!-- Sản phẩm -->
    <div class="grid grid-cols-2 md:grid-cols-4  justify-center gap-8">

        @foreach ($product_list as $product_row)
            <x-product-card :productRow="$product_row" />
        @endforeach

    </div>

    <div class="flex justify-center mt-6">
        <a href="{{ route('site.product') }}"
            class="relative inline-block px-6 py-2 font-semibold text-[#c12e37] border-2 border-[#c12e37] rounded-md overflow-hidden group transition-all duration-300 ease-in-out hover:text-white">
            <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-pink-500 via-red-500 to-yellow-500 transform -translate-x-full group-hover:translate-x-0 transition-all duration-300 ease-in-out"></span>
            <span class="relative z-10"> Xem thêm </span>
        </a>
    </div>
    

</div>
