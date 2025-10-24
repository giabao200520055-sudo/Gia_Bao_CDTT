<div class=" hidden md:block  ">
    <ul class="flex gap-10 justify-center">
       
        @foreach ($menu_list as $menu_item)
            <x-main-menu-item :menu="$menu_item" />
        @endforeach
    </ul>
</div>
