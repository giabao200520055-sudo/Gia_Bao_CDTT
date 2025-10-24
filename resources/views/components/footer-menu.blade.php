<ul class="space-y-2 text-gray-300">
    @foreach ($menu_list as $menu)
        @php
            switch ($menu->type) {
                case 'category':
                    $link = route('site.product', ['category_slugs' => \App\Models\Category::find($menu->table_id)?->slug]);
                    break;
                case 'brand':
                    $link = route('site.product', ['brand_slugs' => \App\Models\Brand::find($menu->table_id)?->slug]);
                    break;
                case 'topic':
                    $link = route('site.post', ['slug' => \App\Models\Topic::find($menu->table_id)?->slug]);
                    break;
                case 'page':
                    $link = route('site.page_detail', ['slug' => \App\Models\Post::find($menu->table_id)?->slug]);
                    break;
                default:
                    $link = url($menu->link);
            }
        @endphp

        <li>
            <a href="{{ $link }}" class=" text-gray-300 hover:text-[#fe5000]">
                {{ $menu->name }}
            </a>
        </li>
    @endforeach
</ul>

 {{-- <pre>@json($menu_list, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)</pre> --}}