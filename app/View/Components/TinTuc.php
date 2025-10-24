<?php

namespace App\View\Components;

use App\Models\Post;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TinTuc extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {

        $args = [
            ['status', '=', 1],
            ['type', '=', 'post'],
           
        ];

        $post_list = Post::where($args)
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();

        return view('components.tin-tuc', compact('post_list'));
       
    }
}
