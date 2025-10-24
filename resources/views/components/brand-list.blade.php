{{-- <div>
    <h2 class="font-bold text-lg text-red-600 uppercase mb-2">Thương hiệu</h2>
    <ul class="space-y-1">
        @foreach ($brand_list as $brand)
            <li>
                <a href="{{ route('site.product') }}?brand_slug={{ $brand->slug }}"
                    class="filter-link"
                    data-type="brand"
                    data-slug="{{ $brand->slug }}">
                     {{ $brand->name }}
                 </a>
            </li>
        @endforeach
    </ul>
</div>

 

 <a class="text-gray-700 hover:text-[#fe5000]"
 href="{{ route('site.product') }}?brand_slug={{ $brand->slug }}">
 {{ $brand->name }}
</a> --}}

<div>
    <h2 class="font-bold text-lg text-red-600 uppercase mb-2">Thương hiệu</h2>
    @foreach ($brand_list as $brand)
        <div>
            <label>
                <input type="checkbox" class="brand-checkbox" value="{{ $brand->slug }}">
                {{ $brand->name }}
            </label>
        </div>
    @endforeach
</div>