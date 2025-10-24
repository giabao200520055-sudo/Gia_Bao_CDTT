<?php

namespace App\Http\Controllers\backend;

use Illuminate\Support\Facades\File;

use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\{
    Product,
    Category,
    Brand,
};
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list = Product::select([
            'product.id',
            'product.name',
            'category.name as category_name',
            'brand.name as brand_name',
            'product.thumbnail',
            'product.status',
        ])
            ->join('category', 'product.category_id', '=', 'category.id')
            ->join('brand', 'product.brand_id', '=', 'brand.id')
            ->orderByDesc('product.created_at')
            ->paginate(5);

        return view('backend.product.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categoryList = Category::
            get();
        $brandList = Brand::
            get();

        return view('backend.product.create', compact('categoryList', 'brandList'));
    }

    /**
     * Store a newly created resource in storage.Z
     */
    public function store(StoreProductRequest $request)
    {
        $product = new Product();
        $product->name = $request->name;
        $product->slug = Str::of($request->name)->slug('-');
        $product->detail = $request->detail;
        $product->description = $request->description;
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;
        $product->price_root = $request->price_root;
        $product->price_sale = $request->price_sale ??  null;
        $product->qty = $request->qty;

        if ($request->hasFile('thumbnail') && $request->file('thumbnail')->isValid()) {
            $file = $request->file('thumbnail');
            $extension = $file->getClientOriginalExtension();

            $filename = $product->slug . '.' . $extension;
            $image_path = public_path('assets/image/product');

            // Tạo thư mục nếu chưa có
            if (!File::exists($image_path)) {
                File::makeDirectory($image_path, 0755, true);
            }

            // Di chuyển ảnh tới thư mục
            $file->move($image_path, $filename);

            // Gán tên ảnh vào model
            $product->thumbnail = $filename;
        }

        $product->status = $request->status;
        $product->created_at = date('d-m-Y H:i:s');
        $product->created_by = Auth::id() ?? 1;
        $product->save();

        return redirect()->route('product.create')->with('success', 'Thêm thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::with([ 'category:id,name', 'brand:id,name', 'createdBy:id,name', 'updatedBy:id,name'])->find($id);

        if ($product == null) {
            return redirect()->route('product.index')->with('error', 'Sản phẩm không tồn tại');
        };
        return view('backend.product.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::find($id);
        if ($product == null) {
            return redirect()->route('product.index')->with('error', 'Sản phẩm không tồn tại');
        };
        $categoryList = Category::get();
        $brandList = Brand::where('status', '!=', 0)->get();

        return view('backend.product.edit', compact('product', 'categoryList', 'brandList'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, string $id)
    {
        $product = Product::find($id);

        if ($product == null) {
            return redirect()->route('product.index')->with('error', 'Sản phẩm không tồn tại');
        };

        $product->name = $request->name;
        $product->slug = Str::of($request->name)->slug('-');
        $product->detail = $request->detail;
        $product->description = $request->description;
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;
        $product->price_root = $request->price_root;
        $product->price_sale = $request->price_sale ?? null;
        $product->qty = $request->qty;

        if ($request->hasFile('thumbnail')) {
            // Xóa ảnh cũ nếu có
            $oldPath = public_path('assets/image/product/' . $product->thumbnail);
            if ($product->thumbnail && File::exists($oldPath)) {
                File::delete($oldPath);
            }

            // Upload ảnh mới
            $file = $request->file('thumbnail');
            $extension = $file->getClientOriginalExtension();
            $filename = $product->slug . '.' . $extension;
            $image_path = public_path('assets/image/product');

            // Tạo thư mục nếu chưa tồn tại
            if (!File::exists($image_path)) {
                File::makeDirectory($image_path, 0755, true);
            }

            $file->move($image_path, $filename);
            $product->thumbnail = $filename;
        } elseif ($product->thumbnail) {
            // Không có ảnh mới, nhưng thay đổi slug => đổi tên file cũ
            $old_image_path = public_path('assets/image/product/' . $product->thumbnail);
            if (File::exists($old_image_path)) {
                $extension = pathinfo($product->thumbnail, PATHINFO_EXTENSION);
                $newName = $product->slug . '.' . $extension;
                $new_image_path = public_path('assets/image/product/' . $newName);

                // Đổi tên file
                File::move($old_image_path, $new_image_path);
                $product->thumbnail = $newName;
            }
        }

        $product->status = $request->status;
        $product->updated_at = date('d-m-Y H:i:s');
        $product->updated_by = Auth::id() ?? 1;



        $product->save();
        return redirect()->route('product.index')->with('success', 'Đã cập nhật sản phẩm');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::onlyTrashed()->find($id);
        $image_path = public_path('assets/image/product/' . $product->thumbnail);

        if ($product == null) {
            return redirect()->route('product.trash')->with('error', 'Không tìm thấy sản phẩm!');
        };

        if ($product->forceDelete()) {
           if (File::exists($image_path)){
                File::delete($image_path);
           }
        };

        return redirect()->route('product.trash')->with('success', 'Đã xóa vĩnh viễn sản phẩm');
    }


    public function status(string $id)
    {
        $product = Product::find($id);
        if (!$product) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Không tìm thấy sản phẩm!']);
            }
            return redirect()->route('product.index')->with('error', 'Không tìm thấy sản phẩm!');
        }
    
        $product->status = $product->status == 1 ? 0 : 1;
        $product->updated_at = now();
        $product->updated_by = Auth::id() ?? 1;
        $product->save();
    
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'status' => $product->status,
                'message' => 'Cập nhật thành công'
            ]);
        }
    
        return redirect()->route('product.index')->with('success', 'Đã cập nhật trạng thái');
    }
    

    public function delete(string $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return redirect()->route('product.index')->with('error', 'Không tìm thấy sản phẩm!');
        }

        $product->delete();

        return redirect()->route('product.index')->with('success', 'Đã chuyển sản phẩm vào thùng rác!');
    }


    public function trash()
    {
        $list = Product::onlyTrashed()
            ->select([
                'product.id',
                'product.name',
                'category.name as category_name',
                'brand.name as brand_name',
                'product.thumbnail',
                'product.status',
            ])
            ->join('category', 'product.category_id', '=', 'category.id')
            ->join('brand', 'product.brand_id', '=', 'brand.id')
            ->orderByDesc('product.created_at')
            ->paginate(5);

        return view('backend.product.trash', compact('list'));
    }



    public function restore(string $id)
    {
        $product = Product::onlyTrashed()->find($id);

        if ($product == null) {
            return redirect()->route('product.trash')->with('error', 'Không tìm thấy sản phẩm!');
        }

        $product->status = 0;
        $product->updated_at = date('d-m-Y H:i:s');
        $product->updated_by = Auth::id() ?? 1;
        $product->restore();
        $product->save();

        return redirect()->route('product.trash')->with('success', 'Đã khôi phục sản phẩm');
    }
}
