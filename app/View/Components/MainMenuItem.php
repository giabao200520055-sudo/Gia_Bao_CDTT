<?php

namespace App\View\Components;

use App\Models\Menu;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MainMenuItem extends Component
{
    public $menu;

    public function __construct($menu)
    {
        $this->menu = $menu;
    }

    public function render(): View|Closure|string
    {
        $args = [
            ['parent_id', '=', $this->menu->id],
            ['position', '=', 'mainmenu'],
            ['status', '=', 1],
        ];

        $menu_list = Menu::where($args)->orderBy('sort_order', 'asc')->get();

        return view('components.main-menu-item', [
            'menu' => $this->menu,
            'menu_list' => $menu_list,
        ]);
    }
}

