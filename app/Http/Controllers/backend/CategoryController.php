<?php

namespace App\Http\Controllers\backend;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list = Category::select([
                'category.id',
                'category.name',
                'category.slug',
                'category.image',
                'category.description',
                'category.status',
                'parent.name as parent_name',
            ])
            ->leftJoin('category as parent', 'category.parent_id', '=', 'parent.id')
            ->orderBy('category.sort_order', 'asc')
            ->paginate(5);

        return view('backend.category.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $listCategory = Category::select(['sort_order', 'name','id'])
            ->get();
        return view('backend.category.create', compact('listCategory'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        // dd($request->all());

        $category = new Category();
        $category->name = $request->name;
        $category->slug = Str::of($request->name)->slug('-');
        $category->parent_id = $request->parent_id;
        Category::where('sort_order', '>=', $request->sort_order)->increment('sort_order');
        $category->sort_order = $request->sort_order;
        $category->description = $request->description;
      
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();

            $filename = $category->slug . '.' . $extension;
            $image_path = public_path('assets/image/category');

           
            if (!File::exists($image_path)) {
                File::makeDirectory($image_path, 0755, true);
            }

          
            $file->move($image_path, $filename);

           
            $category->image = $filename;
        }


        $category->status = $request->status;
        $category->created_at = date('d-m-Y H:i:s');
        $category->created_by = Auth::id() ?? 1;
        $category->save();
        return redirect()->route('category.index')->with('success', 'Thêm thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category::find($id);

        if ($category) {
            $categoryArray = $category->toArray();
        } else {
            return redirect()->route('category.index')->with('error', 'Danh mục không tồn tại');
        }
        return view('backend.category.show', compact('categoryArray'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category::find($id);
        $listCategory = Category::where('id', '!=', $category->id)->get();
        if ($category == null) {
            return redirect()->route('category.index')->with('error', 'Danh mục không tồn tại');
        };


        return view('backend.category.edit', compact('category' , 'listCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, string $id)
    {
        $category = Category::find($id);

        if ($category == null) {
            return redirect()->route('category.index')->with('error', 'Danh mục không tồn tại');
        };

        $category->name = $request->name;
        $category->slug = Str::of($request->name)->slug('-');
        $category->parent_id = $request->parent_id;
        $category->description = $request->description;
        if ($category->sort_order != $request->sort_order) {
            category::where('id', '!=', $category->id)
                ->where('sort_order', '>=', $request->sort_order)
                ->increment('sort_order');
        }

        $category->sort_order = $request->sort_order;



        if ($request->hasFile('image')) {
            // Xóa ảnh cũ nếu có
            $oldPath = public_path('assets/image/category/' . $category->image);
            if ($category->image && File::exists($oldPath)) {
                File::delete($oldPath);
            }

            // Upload ảnh mới
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = $category->slug . '.' . $extension;
            $image_path = public_path('assets/image/category');

            // Tạo thư mục nếu chưa tồn tại
            if (!File::exists($image_path)) {
                File::makeDirectory($image_path, 0755, true);
            }

            $file->move($image_path, $filename);
            $category->image = $filename;
        } elseif ($category->image) {
            // Không có ảnh mới, nhưng thay đổi slug => đổi tên file cũ
            $old_image_path = public_path('assets/image/category/' . $category->image);

            if (File::exists($old_image_path)) {
                $extension = pathinfo($category->image, PATHINFO_EXTENSION);
                $newName = $category->slug . '.' . $extension;
                $new_image_path = public_path('assets/image/category/' . $newName);

                // Đổi tên file
                File::move($old_image_path, $new_image_path);
                $category->image = $newName;
            }
        }

        $category->status = $request->status;
        $category->updated_at = date('d-m-Y H:i:s');
        $category->created_by = Auth::id() ?? 1;
        $category->save();
        return redirect()->route('category.index')->with('success', 'Thêm thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::onlyTrashed()->find($id);

        $menu = Menu::withTrashed()
        ->where([['table_id', $id], ['type', '=', 'category']])
        ->first();

        $image_path = public_path('assets/image/category/' . $category->image);

        if ($category == null) {
            return redirect()->route('category.trash')->with('error', 'Danh mục không tồn tại');
        };

        if ($category->forceDelete()) {
            if (File::exists($image_path)) {
                File::delete($image_path);
            }
        };

        if ($menu) {
            $menu->forceDelete();
        }

        return redirect()->route('category.trash')->with('success', 'Đã xóa vĩnh viễn ');
    }

    public function status(string $id)
    {
        $category = Category::find($id);
        if (!$category) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Không tìm thấy danh mục']);
            }
            return redirect()->route('category.index')->with('error', 'Không tìm thấy danh mục');
        }
        $category->status = ($category->status == 1) ? 0 : 1;
        $category->updated_at = date('d-m-Y H:i:s');
        $category->updated_by = Auth::id() ?? 1;
        $category->save();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'status' => $category->status,
                'message' => 'Cập nhật thành công'
            ]);
        }
        return redirect()->route('category.index')->with('success', 'Đã cập nhật trạng thái');
    }

    public function delete(string $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return redirect()->route('category.index')->with('error', 'Danh mục không tòn tại');
        }

        $category->delete();

        return redirect()->route('category.index')->with('success', 'Đã chuyển vào thùng rác!');
    }

    public function trash()
    {
        $list = Category::onlyTrashed()
        ->select([
            'category.id',
            'category.name',
            'category.slug',
            'category.image',
            'category.description',
            'category.status',
            'parent.name as parent_name',
        ])
        ->leftJoin('category as parent', 'category.parent_id', '=', 'parent.id')
        ->paginate(5);

        return view('backend.category.trash', compact('list'));
    }

    public function restore(string $id)
    {
        $category =  Category::onlyTrashed()->where('id', $id)->first();

        if ($category == null) {
            return redirect()->route('category.trash')->with('error', 'Danh mục không tồn tại');
        }

        $category->restore();


        $category->status = 0;
        $category->updated_at =date('d-m-Y H:i:s');
        $category->updated_by = Auth::id() ?? 1;
        $category->save();

        return redirect()->route('category.trash')->with('success', 'Khôi phục thành công!');
    }
}
