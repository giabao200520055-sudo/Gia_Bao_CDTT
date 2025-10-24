
{{-- <pre>@json($category_list, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)</pre> --}}


@foreach($category_list as $category)
    
    <h1 class="mb-3 text-3xl">
        <strong class="border-b-2 border-[#c12e37]">{{ $category->name }}</strong>
    </h1>

    <div class="grid grid-cols-4 gap-4 mb-8">
        @forelse($category->products as $product)
            {{-- Gọi component ProductCard --}}
            <x-product-card :product-row="$product" />
        @empty
            <p>Không có sản phẩm nào trong danh mục này.</p>
        @endforelse
        
    </div>
    <div class="flex justify-center mt-6">
        <a href="{{ route('site.product') }}"
            class="relative inline-block px-6 py-2 font-semibold text-[#c12e37] border-2 border-[#c12e37] rounded-md overflow-hidden group transition-all duration-300 ease-in-out hover:text-white">
            <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-pink-500 via-red-500 to-yellow-500 transform -translate-x-full group-hover:translate-x-0 transition-all duration-300 ease-in-out"></span>
            <span class="relative z-10"> Xem thêm </span>
        </a>
    </div>
@endforeach
