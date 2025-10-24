<?php

namespace App\Http\Controllers\backend;

use Illuminate\Support\Facades\File;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBannerRequest;
use App\Http\Requests\UpdateBannerRequest;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list = Banner::select([
                'id',
                'name',
                'image',
                'position',
                'description',
                'status',
            ])
            ->orderBy('sort_order', 'asc')
            ->paginate(5);

        return view('backend.banner.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $listBanner = Banner::select(['sort_order', 'name',])
            ->get();
        return view('backend.banner.create', compact('listBanner'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBannerRequest $request)
    {
        $banner = new Banner();
        $banner->name = $request->name;
        $banner->link = $request->link;
        Banner::where('sort_order', '>=', $request->sort_order)->increment('sort_order');
        $banner->sort_order = $request->sort_order;
        $banner->position = $request->position;
        $banner->description = $request->description;

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();

            $filename = Str::of($request->name)->slug('-') . '.' . $extension;
            $image_path = public_path('assets/image/banner');


            if (!File::exists($image_path)) {
                File::makeDirectory($image_path, 0755, true);
            }


            $file->move($image_path, $filename);


            $banner->image = $filename;
        }

        $banner->status = $request->status;
        $banner->created_at = date('d-m-Y H:i:s');
        $banner->created_by = Auth::id() ?? 1;
        $banner->save();
        return redirect()->route('banner.index')->with('success', 'Thêm thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $banner = Banner::find($id);

        if ($banner) {
            $bannerArray = $banner->toArray();
        } else {
            return redirect()->route('banner.index')->with('error', 'Không tìm thấy banner');
        }
        return view('backend.banner.show', compact('bannerArray'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $banner = Banner::find($id);
        $listBanner = Banner::get();
        if ($banner == null) {
            return redirect()->route('banner.index')->with('error', 'Sản phẩm không tồn tại');
        };


        return view('backend.banner.edit', compact('banner', 'listBanner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBannerRequest $request, string $id)
    {
        $banner = Banner::find($id);

        if ($banner == null) {
            return redirect()->route('banner.index')->with('error', 'Không tìm thấy banner');
        };


        $banner->name = $request->name;
        $banner->link = $request->link;
        if ($banner->sort_order != $request->sort_order) {
            Banner::where('id', '!=', $banner->id)
                ->where('sort_order', '>=', $request->sort_order)
                ->increment('sort_order');
        }

        $banner->sort_order = $request->sort_order;
        $banner->position = $request->position;
        $banner->description = $request->description;

        if ($request->hasFile('image')) {
            // Xóa ảnh cũ nếu có
            $oldPath = public_path('assets/image/banner/' . $banner->image);
            if ($banner->image && File::exists($oldPath)) {
                File::delete($oldPath);
            }

            // Upload ảnh mới
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = Str::of($banner->name)->slug('-') . '.' . $extension;
            $image_path = public_path('assets/image/banner');

            // Tạo thư mục nếu chưa tồn tại
            if (!File::exists($image_path)) {
                File::makeDirectory($image_path, 0755, true);
            }

            $file->move($image_path, $filename);
            $banner->image = $filename;
        } elseif ($banner->image) {
            // Không có ảnh mới, nhưng thay đổi slug => đổi tên file cũ
            $old_image_path = public_path('assets/image/banner/' . $banner->image);

            if (File::exists($old_image_path)) {
                $extension = pathinfo($banner->image, PATHINFO_EXTENSION);
                $newName = Str::of($banner->name)->slug('-') . '.' . $extension;
                $new_image_path = public_path('assets/image/banner/' . $newName);

                // Đổi tên file
                File::move($old_image_path, $new_image_path);
                $banner->image = $newName;
            }
        }

        $banner->status = $request->status;
        $banner->updated_at = date('d-m-Y H:i:s');
        $banner->updated_by = Auth::id() ?? 1;
        $banner->save();

        return redirect()->route('banner.create')->with('success', 'Cập nhật thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $banner = Banner::onlyTrashed()->find($id);
        $image_path = public_path('assets/image/banner/' . $banner->thumbnail);

        if ($banner == null) {
            return redirect()->route('banner.trash')->with('error', 'Không tìm thấy banner');
        };

        if ($banner->forceDelete()) {
            if (File::exists($image_path)) {
                File::delete($image_path);
            }
        };

        return redirect()->route('banner.trash')->with('success', 'Đã xóa vĩnh viễn banner');
    }

    public function status(string $id)
    {
        $banner = Banner::find($id);
        if (!$banner) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Không tìm thấy banner']);
            }
            return redirect()->route('banner.index')->with('error', 'Không tìm thấy banner');
        }
        $banner->status = ($banner->status == 1) ? 0 : 1;
        $banner->updated_at = date('d-m-Y H:i:s');
        $banner->updated_by = Auth::id() ?? 1;
        $banner->save();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'status' => $banner->status,
                'message' => 'Cập nhật thành công'
            ]);
        }

        return redirect()->route('banner.index')->with('success', 'Đã cập nhật trạng thái');
    }

    public function delete(string $id)
    {
        $banner = Banner::find($id);
        if (!$banner) {
            return redirect()->route('banner.index')->with('error', 'Banner không tòn tại');
        }

        $banner->delete();

        return redirect()->route('banner.index')->with('success', 'Đã chuyển vào thùng rác!');
    }

    public function trash()
    {
        $list = Banner::onlyTrashed()
            ->select([
                'id',
                'name',
                'image',
                'position',
                'description',
                'status',
            ])
            ->orderBy('sort_order', 'asc')
            ->paginate(5);

        return view('backend.banner.trash', compact('list'));
    }

    public function restore(string $id)
    {
        $banner = Banner::onlyTrashed()->find($id);

        if ($banner == null) {
            return redirect()->route('banner.trash')->with('error', 'Không tìm thấy banner');
        }

        $banner->restore();


        $banner->status = 0;
        $banner->updated_at = date('d-m-Y H:i:s');
        $banner->updated_by = Auth::id() ?? 1;
        $banner->save();

        return redirect()->route('banner.trash')->with('success', 'Khôi phục thành công!');
    }
}
