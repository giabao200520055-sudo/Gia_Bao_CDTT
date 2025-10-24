<?php

namespace App\Http\Controllers\backend;

use Illuminate\Support\Facades\File;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBrandRequest;
use App\Http\Requests\UpdateBrandRequest;
use App\Models\Brand;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list = Brand::select([
            'id',
            'name',
            'slug',
            'image',
            'description',
            'status',
        ])
            ->orderBy('sort_order', 'asc')
            ->paginate(5);

        return view('backend.brand.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $listBrand = Brand::select(['sort_order', 'name',])
            ->get();
        return view('backend.brand.create', compact('listBrand'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBrandRequest $request)
    {
        $brand = new Brand();
        $brand->name = $request->name;
        $brand->slug = Str::of($request->name)->slug('-');
        brand::where('sort_order', '>=', $request->sort_order)->increment('sort_order');
        $brand->sort_order = $request->sort_order;
        $brand->description = $request->description;
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();

            $filename = $brand->slug . '.' . $extension;
            $image_path = public_path('assets/image/brand');


            if (!File::exists($image_path)) {
                File::makeDirectory($image_path, 0755, true);
            }


            $file->move($image_path, $filename);


            $brand->image = $filename;
        }

        $brand->status = $request->status;
        $brand->created_at = date('d-m-Y H:i:s');
        $brand->created_by = Auth::id() ?? 1;
        $brand->save();
        return redirect()->route('brand.index')->with('success', 'Thêm thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $brand = Brand::find($id);

        if ($brand) {
            $brandArray = $brand->toArray();
        } else {
            return redirect()->route('brand.index')->with('error', 'thương hiệu không tồn tại');
        }
        return view('backend.brand.show', compact('brandArray'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $brand = Brand::find($id);
        $listBrand = Brand::where('id', '!=', $brand->id)->get();

        if ($brand == null) {
            return redirect()->route('brand.index')->with('error', 'Thương hiệu không tồn tại');
        };


        return view('backend.brand.edit', compact('brand', 'listBrand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBrandRequest $request, string $id)
    {
        $brand = Brand::find($id);

        if ($brand == null) {
            return redirect()->route('brand.index')->with('error', 'Thương hiệu không tồn tại');
        };

        $brand->name = $request->name;
        $brand->slug = Str::of($request->name)->slug('-');

        if ($brand->sort_order != $request->sort_order) {
            Brand::where('id', '!=', $brand->id)
                ->where('sort_order', '>=', $request->sort_order)
                ->increment('sort_order');
        }

        $brand->sort_order = $request->sort_order;



        if ($request->hasFile('image')) {
            // Xóa ảnh cũ nếu có
            $oldPath = public_path('assets/image/brand/' . $brand->image);
            if ($brand->image && File::exists($oldPath)) {
                File::delete($oldPath);
            }

            // Upload ảnh mới
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = $brand->slug . '.' . $extension;
            $image_path = public_path('assets/image/brand');

            // Tạo thư mục nếu chưa tồn tại
            if (!File::exists($image_path)) {
                File::makeDirectory($image_path, 0755, true);
            }

            $file->move($image_path, $filename);
            $brand->image = $filename;
        } elseif ($brand->image) {
            // Không có ảnh mới, nhưng thay đổi slug => đổi tên file cũ
            $old_image_path = public_path('assets/image/brand/' . $brand->image);

            if (File::exists($old_image_path)) {
                $extension = pathinfo($brand->image, PATHINFO_EXTENSION);
                $newName = $brand->slug . '.' . $extension;
                $new_image_path = public_path('assets/image/brand/' . $newName);

                // Đổi tên file
                File::move($old_image_path, $new_image_path);
                $brand->image = $newName;
            }
        }

        $brand->status = $request->status;
        $brand->updated_at = date('d-m-Y H:i:s');
        $brand->created_by = Auth::id() ?? 1;
        $brand->save();
        return redirect()->route('brand.index')->with('success', 'Thêm thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $brand = Brand::onlyTrashed()->find($id);
        $menu = Menu::withTrashed()
            ->where([['table_id', $id], ['type', '=', 'brand']])
            ->first();

        $image_path = public_path('assets/image/brand/' . $brand->image);

        if ($brand == null) {
            return redirect()->route('brand.trash')->with('error', 'Thương hiệu không tồn tại');
        };

        if ($brand->forceDelete()) {
            if (File::exists($image_path)) {
                File::delete($image_path);
            }
        };

        if ($menu) {
            $menu->forceDelete();
        }

        return redirect()->route('brand.trash')->with('success', 'Đã xóa vĩnh viễn ');
    }

    public function status(string $id)
    {
        $brand = Brand::find($id);
        if (!$brand) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Không tìm thấy thương hiệu']);
            }
            return redirect()->route('brand.index')->with('error', 'Không tìm thấy thương hiệu');
        }
        $brand->status = ($brand->status == 1) ? 0 : 1;
        $brand->updated_at = date('d-m-Y H:i:s');
        $brand->updated_by = Auth::id() ?? 1;
        $brand->save();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'status' => $brand->status,
                'message' => 'Cập nhật thành công'
            ]);
        }

        return redirect()->route('brand.index')->with('success', 'Đã cập nhật trạng thái');
    }

    public function delete(string $id)
    {
        $brand = Brand::find($id);
       
        if (!$brand) {
            return redirect()->route('brand.index')->with('error', 'Thương hiệu không tòn tại');
        }

        $brand->delete();

       

        return redirect()->route('brand.index')->with('success', 'Đã chuyển vào thùng rác!');
    }

    public function trash()
    {
        $list = Brand::onlyTrashed()
            ->select([
                'id',
                'name',
                'slug',
                'image',
                'description',
                'status',
            ])
            ->orderBy('sort_order', 'asc')
            ->paginate(5);

        return view('backend.brand.trash', compact('list'));
    }

    public function restore(string $id)
    {
        $brand = Brand::onlyTrashed()->find($id);
      
        if ($brand == null) {
            return redirect()->route('brand.trash')->with('error', 'Thương hiệu không tồn tại');
        }

        $brand->restore();
       

        $brand->status = 0;
        $brand->updated_at = date('d-m-Y H:i:s');
        $brand->updated_by = Auth::id() ?? 1;
        $brand->save();

        return redirect()->route('brand.trash')->with('success', 'Khôi phục thành công!');
    }
}
