<li class="group relative pt-2">
    @php
        switch ($menu->type) {
            case 'category':
                $link = route('site.product', ['category_slugs' => \App\Models\Category::find($menu->table_id)?->slug]);
                break;
            case 'brand':
                $link = route('site.product', ['brand_slugs' => \App\Models\Brand::find($menu->table_id)?->slug]);
                break;
            case 'topic':
                $link = route('site.topic', ['slug' => \App\Models\Topic::find($menu->table_id)?->slug]);
                break;
            case 'page':
                $link = route('site.page', ['slug' => \App\Models\Post::find($menu->table_id)?->slug]);
                break;
            default:
                $link = url($menu->link);
        }
    @endphp

    <a href="{{ $link }}" class="hover:text-[#fe5000] font-bold text-gray-700 pb-3">
        {{ $menu->name }}
    </a>

    @if ($menu_list != null && count($menu_list) > 0)
        <ul class="absolute -left-2 hidden w-48 bg-white shadow-lg border border-gray-200 rounded-md group-hover:block z-50 mt-2">
            @foreach ($menu_list as $item)
                @php
                    switch ($item->type) {
                        case 'category':
                            $sublink = route('site.product', ['category_slugs' => \App\Models\Category::find($item->table_id)?->slug]);
                            break;
                        case 'brand':
                            $sublink = route('site.product', ['brand_slugs' => \App\Models\Brand::find($item->table_id)?->slug]);
                            break;
                        case 'topic':
                            $sublink = route('site.topic', ['slug' => \App\Models\Topic::find($item->table_id)?->slug]);
                            break;
                        case 'page':
                            $sublink = route('site.page', ['slug' => \App\Models\Post::find($item->table_id)?->slug]);
                            break;
                        default:
                            $sublink = url($item->link);
                    }
                @endphp
                <li>
                    <a href="{{ $sublink }}" class="block px-4 py-2 hover:bg-[#fe5000] hover:text-white">
                        {{ $item->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</li>


{{-- <pre class="z-40">@json($menu_list, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)</pre> --}}
