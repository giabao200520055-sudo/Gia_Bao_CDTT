<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $args = ['status' => 1];

        // Lọc theo danh mục (bao gồm cả danh mục con)
        if ($request->category_slugs) {
            $slugs = explode(',', $request->category_slugs);
            $categoryRootIds = Category::whereIn('slug', $slugs)->pluck('id')->toArray();

            // Duyệt từng danh mục, lấy thêm con cháu bằng hàm getListCategory
            $categoryIds = [];
            foreach ($categoryRootIds as $id) {
                $categoryIds = array_merge($categoryIds, $this->getListCategory($id));
            }

            $categoryIds = array_unique($categoryIds); // Xóa trùng ID
            $args['category_id'] = $categoryIds;
        }


        // Lọc theo thương hiệu
        if ($request->brand_slugs) {
            $slugs = explode(',', $request->brand_slugs);
            $brandIds = Brand::whereIn('slug', $slugs)->pluck('id')->toArray();
            if ($brandIds) {
                $args['brand_id'] = $brandIds;
            }
        }

        $product_query = Product::where('status', 1);

        if (!empty($args['category_id'])) {
            $product_query->whereIn('category_id', $args['category_id']);
        }
        if (!empty($args['brand_id'])) {
            $product_query->whereIn('brand_id', $args['brand_id']);
        }

        // Lọc theo khoảng giá
        if ($request->max_price) {
            $product_query->where('price_root', '<=', $request->max_price);
        }

        $product_list = $product_query->orderBy('created_at', 'desc')->paginate(6);

        return view('frontend.product', compact('product_list'));
    }


    public function search(Request $request)
    {
        $keyword = $request->input('keyword');
        if (!$keyword) {
            return response()->json([]);
        }

        $products = Product::select('id', 'name', 'slug', 'price_root', 'price_sale', 'thumbnail')
            ->where('name', 'like', '%' . $keyword . '%')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return response()->json($products);
    }







    public function detail($slug)
    {
        $product_item = Product::select(
            'product.*',
            'category.name as category_name',
            'brand.name as brand_name'
        )
            ->join('category', 'product.category_id', '=', 'category.id')
            ->join('brand', 'product.brand_id', '=', 'brand.id')
            ->where([
                ['product.status', '=', 1],
                ['product.slug', '=', $slug]
            ])
            ->first();

        if (!$product_item) {
            abort(404); // hoặc redirect()->route('404')
        }

        $listCategoryId = $this->getListCategory($product_item->category_id);

        $product_list = Product::where('status', 1)
            ->where('id', '!=', $product_item->id)
            ->whereIn('category_id', $listCategoryId)
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();

        return view('frontend.product-detail', compact('product_item', 'product_list'));
    }



    private function getListCategory($category_id)
    {
        $listId = [];
        array_push($listId, $category_id);

        $category_list1 = Category::select('id')
            ->where([
                ['status', '=', 1],
                ['parent_id', '=', $category_id]
            ])->get();

        if (count($category_list1) > 0) {
            foreach ($category_list1 as $row1) {
                array_push($listId, $row1->id);

                $category_list2 = Category::select('id')
                    ->where([
                        ['status', '=', 1],
                        ['parent_id', '=', $row1->id]
                    ])->get();

                if (count($category_list2) > 0) {
                    foreach ($category_list2 as $row2) {
                        array_push($listId, $row2->id);

                        $category_list3 = Category::select('id')
                            ->where([
                                ['status', '=', 1],
                                ['parent_id', '=', $row2->id]
                            ])->get();

                        if (count($category_list3) > 0) {
                            foreach ($category_list3 as $row3) {
                                array_push($listId, $row3->id);
                            }
                        }
                    }
                }
            }
        }

        return $listId;
    }
}
