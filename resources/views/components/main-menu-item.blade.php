<li class="group relative ">
   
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
                $link = route('site.page', ['slug' => \App\Models\Post::find($menu->table_id)?->slug]);
                break;
            default:
                $link = url($menu->link);
        }
    @endphp

    <a href="{{ $link }}" class="hover:text-[#fe5000] font-bold text-gray-700  px-4 p-2 block">
        {{ $menu->name }}
    </a>

    @if ($menu_list && count($menu_list) > 0)
    <ul class="absolute left-0 top-12 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 ease-in-out bg-white shadow-lg border border-gray-200 rounded-md min-w-[180px] z-50">

            @foreach ($menu_list as $child)
                <li class="group/child relative ">
                    @php
                        switch ($child->type) {
                            case 'category':
                                $sublink = route('site.product', ['category_slugs' => \App\Models\Category::find($child->table_id)?->slug]);
                                break;
                            case 'brand':
                                $sublink = route('site.product', ['brand_slugs' => \App\Models\Brand::find($child->table_id)?->slug]);
                                break;
                            case 'topic':
                                $sublink = route('site.post', ['slug' => \App\Models\Topic::find($child->table_id)?->slug]);
                                break;
                            case 'page':
                                $sublink = route('site.page', ['slug' => \App\Models\Post::find($child->table_id)?->slug]);
                                break;
                            default:
                                $sublink = url($child->link);
                        }
                    @endphp

                    <a href="{{ $sublink }}" class="block px-4 py-2 hover:bg-[#fe5000] hover:text-white hover:rounded-md whitespace-nowrap">
                        {{ $child->name }}
                    </a>

                    @if ($child->children && count($child->children) > 0)
                    <ul class="absolute left-full top-4 opacity-0 invisible group-hover/child:opacity-100 group-hover/child:visible transition-all duration-300 ease-in-out bg-white border border-gray-200 shadow-lg rounded-md min-w-[180px] z-50">

                            @foreach ($child->children as $grandchild)
                                @php
                                    $glink = route('site.product', ['category_slugs' => \App\Models\Category::find($grandchild->table_id)?->slug]);
                                @endphp
                                <li>
                                    <a href="{{ $glink }}" class="block px-4 py-2 hover:bg-[#fe5000] hover:text-white hover:rounded-md">
                                        {{ $grandchild->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</li>
