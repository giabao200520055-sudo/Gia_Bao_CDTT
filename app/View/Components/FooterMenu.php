<?php

namespace App\View\Components;

use App\Models\Menu;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class FooterMenu extends Component
{
    public $position;

    public function __construct($position = 'footer')
    {
        $this->position = $position;
    }

    public function render(): View
    {
        $menu_list = Menu::where([
            ['parent_id', '=', 0],
            ['position', '=', $this->position],
            ['status', '=', 1],
        ])->orderBy('sort_order', 'asc')->get();

        return view('components.footer-menu', compact('menu_list'));
    }
}
