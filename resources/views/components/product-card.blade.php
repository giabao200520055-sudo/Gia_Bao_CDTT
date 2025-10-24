<div class="shadow-md group bg-white w-72 p-3 h-[410px] border border-gray-200 flex flex-col justify-between">
    <div>
        @if ($product->price_sale && $product->price_sale < $product->price_root)
            @php
                $discount = 100 - floor(($product->price_sale / $product->price_root) * 100);
            @endphp
            <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded mb-2 inline-block">
                {{ $discount }}% OFF
            </span>
        @endif

        <a href="{{ route('site.product_detail', ['slug' => $product->slug]) }}">
            <img class="w-full h-56 group-hover:scale-110 transition duration-300 ease-in-out"
                src="{{ asset('assets/image/product/' . $product->thumbnail) }}" alt="{{ $product->thumbnail }}">
        </a>
    </div>

    <div>
        <a href="{{ route('site.product_detail', ['slug' => $product->slug]) }}">
            <p class="font-medium mt-2">{{ $product->name }}</p>
        </a>

        <div class="flex justify-between items-center mt-3">
            @if ($product->price_sale)
                <span class="font-bold text-red-600">{{ number_format($product->price_sale, 0, ',', '.') }}₫</span>
                <del class="text-red-600">{{ number_format($product->price_root, 0, ',', '.') }}₫</del>
            @else
                <span class="font-bold text-red-600">{{ number_format($product->price_root, 0, ',', '.') }}₫</span>
            @endif

            <img class="btn-add-cart w-9 h-9 cursor-pointer hover:scale-110" data-product_id="{{ $product->id }}"
                src="{{ asset('assets/image/icon/add-to-cart.png') }}" alt="add to cart">
        </div>
    </div>
</div>
