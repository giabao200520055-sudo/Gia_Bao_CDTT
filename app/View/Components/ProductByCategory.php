<?php

namespace App\View\Components;

use App\Models\Category;
use App\Models\Product;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ProductByCategory extends Component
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
        // Lấy danh mục cha
        $category_list = Category::select('id', 'name')
            ->where('status', 1)
            ->where('parent_id', 0)
            ->orderBy('sort_order')
            ->get();

        foreach ($category_list as $category) {
            // Lấy các ID của danh mục con
            $childCategoryIds = Category::where('parent_id', $category->id)
                ->pluck('id')
                ->toArray();

            // Gom luôn ID danh mục cha vào
            $categoryIds = array_merge([$category->id], $childCategoryIds);

            // Lấy sản phẩm thuộc danh mục cha hoặc các danh mục con
            $products = Product::select('id', 'name', 'slug', 'price_root', 'price_sale', 'thumbnail', 'category_id')
                ->whereIn('category_id', $categoryIds)
                ->where('status', 1)
                ->orderBy('created_at', 'desc')
                ->limit(4)
                ->get();

            // Gán vào object category để dễ gọi
            $category->products = $products;
        }

        return view('components.product-by-category', compact('category_list'));
    }
}
