<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $list_banner = Banner::select([
           
            'image',
         
        ])
        ->orderby('sort_order', 'desc')
        ->get();
      
       

   
        return view('frontend.home', compact('list_banner'));
    }

   
}
