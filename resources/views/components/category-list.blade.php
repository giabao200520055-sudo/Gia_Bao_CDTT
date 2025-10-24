{{-- <div>
    <h2 class="font-bold text-lg text-red-600 uppercase mb-2">Danh mục</h2>
    <ul  class="space-y-1">
        @foreach ($category_list as $category)
            <li>
                <a href="{{ route('site.product') }}?category_slug={{ $category->slug }}"
                    class="filter-link"
                    data-type="category"
                    data-slug="{{ $category->slug }}">
                     {{ $category->name }}
                 </a>
                 
            </li>
        @endforeach
    </ul>
    
</div> --}}

{{-- <a class="text-gray-700 hover:text-[#fe5000]" href="{{ route('site.product') }}?category_slug={{ $category->slug }}">
    {{ $category->name }}
</a> --}}

<div>
    <h2 class="font-bold text-lg text-red-600 uppercase mb-2">Danh mục</h2>
    @foreach ($category_list as $category)
        <div>
            <label>
                <input type="checkbox" class="category-checkbox" value="{{ $category->slug }}">
                {{ $category->name }}
            </label>
        </div>
    @endforeach
</div>