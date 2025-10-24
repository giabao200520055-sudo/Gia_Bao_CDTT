<?php

namespace App\Http\Controllers\backend;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuRequest;
use App\Http\Requests\UpdateMenuRequest;
use App\Models\{
    Menu,
    Category,
    Brand,
    Topic,
    Post,
};
use Illuminate\Support\Facades\Log;

use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list = Menu::select([
            'menu.id',
            'menu.name',
            'menu.link',
            'menu.parent_id',
            'menu.type',
            'menu.position',
            'menu.status',
            'parent.name as parent_name',
        ])
            ->leftJoin('menu as parent', 'menu.parent_id', '=', 'parent.id')
            ->orderby('menu.sort_order', 'ASC')
            ->paginate(5);


        return view('backend.menu.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $list = Menu::get();

        $categoryList = Category::orderBy('created_at', 'DESC')
            ->select('id', 'name')
            ->get();
        $brandList = Brand::orderBy('created_at', 'DESC')
            ->select('id', 'name')
            ->get();
        $topicList = Topic::orderBy('created_at', 'DESC')
            ->select('id', 'name')
            ->get();
        $pageList = Post::where('type', 'page')
            ->orderBy('created_at', 'DESC')
            ->select('id', 'title')
            ->get();


        return view('backend.menu.create', compact('list', 'categoryList', 'brandList', 'topicList', 'pageList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMenuRequest $request)
    {

        if ($request->has('createCategory')) {
            $listid = $request->categoryid;

            if ($listid) {
                foreach ($listid as $id) {
                    $category = Category::find($id);

                    if ($category != null) {
                        $menu = new Menu();
                        $menu->name = $category->name;
                        $menu->link = "danh-muc/" . $category->slug;
                        if (Menu::where('link', $menu->link)->exists()) {
                            return redirect()->route('menu.create')->with('error', 'Menu đã tồn tại!');
                        }
                        $menu->sort_order = 0;
                        $menu->parent_id = $request->parent_id;
                        $menu->type = 'category';
                        $menu->position = $request->position;
                        $menu->table_id = $id;
                        $menu->created_at = date('Y-m-d H:i:s');
                        $menu->created_by = Auth::id() ?? 1;
                        $menu->status = $request->status;
                        $menu->save();
                    }
                }
                return redirect()->route('menu.index')->with('success', 'Thêm thành công!');
            }
        }
        if ($request->has('createBrand')) {
            $listid = $request->brandid;
            if ($listid) {
                foreach ($listid as $id) {
                    $brand = Brand::find($id);
                    if ($brand != null) {
                        $menu = new Menu();
                        $menu->name = $brand->name;
                        $menu->link = "thuong-hieu/" . $brand->slug;
                        if (Menu::where('link', $menu->link)->exists()) {
                            return redirect()->route('menu.create')->with('error', 'Menu đã tồn tại!');
                        }
                        $menu->sort_order = 0;
                        $menu->parent_id = $request->parent_id;;
                        $menu->type = 'brand';
                        $menu->position = $request->position;
                        $menu->table_id = $id;
                        $menu->created_at = date('Y-m-d H:i:s');
                        $menu->created_by = Auth::id() ?? 1;
                        $menu->status = $request->status;
                        $menu->save();
                    }
                }
                return redirect()->route('menu.index')->with('success', 'Thêm thành công!');
            } else {
                echo "khong co";
            }
        }
        if ($request->has('createTopic')) {
            $listid = $request->topicid;
            if ($listid) {
                foreach ($listid as $id) {
                    $topic = topic::find($id);
                    if ($topic != null) {
                        $menu = new Menu();
                        $menu->name = $topic->name;
                        $menu->link = "chu-de/" . $topic->slug;
                        if (Menu::where('link', $menu->link)->exists()) {
                            return redirect()->route('menu.create')->with('error', 'Menu đã tồn tại!');
                        }
                        $menu->sort_order = 0;
                        $menu->parent_id = $request->parent_id;;
                        $menu->type = 'topic';
                        $menu->position = $request->position;
                        $menu->table_id = $id;
                        $menu->created_at = date('Y-m-d H:i:s');
                        $menu->created_by = Auth::id() ?? 1;
                        $menu->status = $request->status;
                        $menu->save();
                    }
                }
                return redirect()->route('menu.index')->with('success', 'Thêm thành công!');
            } else {
                echo "khong co";
            }
        }
        if ($request->has('createPage')) {
            $listid = $request->pageid;
            if ($listid) {
                foreach ($listid as $id) {
                    $page = Post::where([['id', '=', $id], ['type', '=', 'page']])->first();
                    if ($page != null) {
                        $menu = new Menu();
                        $menu->name = $page->title;
                        $menu->link = "trang-don/" . $page->slug;
                        if (Menu::where('link', $menu->link)->exists()) {
                            return redirect()->route('menu.create')->with('error', 'Menu đã tồn tại!');
                        }
                        $menu->sort_order = 0;
                        $menu->parent_id = $request->parent_id;;
                        $menu->type = 'page';
                        $menu->position = $request->position;
                        $menu->table_id = $id;
                        $menu->created_at = date('Y-m-d H:i:s');
                        $menu->created_by = Auth::id() ?? 1;
                        $menu->status = $request->status;
                        $menu->save();
                    }
                }
                return redirect()->route('menu.index')->with('success', 'Thêm thành công!');
            } else {
                echo "khong co";
            }
        }
        if ($request->has('createCustom')) {
            if (isset($request->name, $request->link)) {
                $menu = new Menu();
                $menu->name = $request->name;
                $menu->link = $request->link;
                if (Menu::where('link', $menu->link)->exists()) {
                    return redirect()->route('menu.create')->with('error', 'Menu đã tồn tại!');
                }
                $menu->sort_order = 0;
                $menu->parent_id = $request->parent_id;;
                $menu->type = 'custom';
                $menu->position = $request->position;
                $menu->created_at = date('Y-m-d H:i:s');
                $menu->created_by = Auth::id() ?? 1;
                $menu->status = $request->status;
                $menu->save();
                return redirect()->route('menu.index')->with('success', 'Thêm thành công!');
            }
        }

        return redirect()->route('menu.create')->with('error', 'Không xác định được loại menu cần tạo');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $menu = Menu::find($id);

        if ($menu) {
            $menuArray = $menu->toArray();
        } else {
            return redirect()->route('brand.index')->with('error', 'Meu không tồn tại');
        }
        return view('backend.menu.show', compact('menuArray'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $menu = Menu::find($id);
        $list = Menu::where('id', '!=', $id)->get();
        if ($menu == null) {
            return redirect()->route('menu.index')->with('error', 'Menu không tồn tại');
        };
        return view('backend.menu.edit', compact('menu', 'list'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMenuRequest $request, string $id)
    {
        $menu = Menu::find($id);


        if ($menu->type === 'custom') {
            $menu->name = $request->name;
            $menu->link = $request->link;
        }

        if ($menu->sort_order != $request->sort_order) {
            Menu::where('id', '!=', $menu->id)
                ->where('sort_order', '>=', $request->sort_order)
                ->increment('sort_order');
        }

        $menu->sort_order = $request->sort_order;

        $menu->position = $request->position;
        $menu->parent_id = $request->parent_id;
        $menu->status = $request->status;
        $menu->updated_at = date('d-m-Y H:i:s');
        $menu->updated_by = Auth::id();
        $menu->save();

        return redirect()->route('menu.index')->with('success', 'Cập nhật menu thành công');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $menu = Menu::onlyTrashed()->find($id);


        if ($menu == null) {
            return redirect()->route('menu.trash')->with('error', 'Menu không tồn tại');
        };

        $menu->forceDelete();

        return redirect()->route('menu.trash')->with('success', 'Đã xóa vĩnh viễn ');
    }

    public function status(string $id)
    {
        $menu = Menu::find($id);
        if (!$menu) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Không tìm thấy menu']);
            }
            return redirect()->route('menu.index')->with('error', 'Không tìm thấy menu');
        }
        $menu->status = ($menu->status == 1) ? 0 : 1;
        $menu->updated_at = date('Y-m-d H:i:s');
        $menu->updated_by = Auth::id() ?? 1;
        $menu->save();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'status' => $menu->status,
                'message' => 'Cập nhật trạng thái thành công'
            ]);
        }
        
        return redirect()->route('menu.index')->with('success', 'Cập nhật trạng thái thành công!');
    }

    public function delete(string $id)
    {
        $menu = Menu::find($id);
        if (!$menu) {
            return redirect()->route('menu.index');
        }

        $menu->delete();

        return redirect()->route('menu.index')->with('success', 'Đã chuyển vào thùng rác!');
    }

    public function trash()
    {
        $list = Menu::onlyTrashed()
            ->select([
                'id',
                'name',
                'link',
                'parent_id',
                'type',
                'position',
                'status',
            ])

            ->orderByDesc('created_at')
            ->paginate(5);

        return view('backend.menu.trash', compact('list'));
    }

    public function restore(string $id)
    {
        $menu = Menu::onlyTrashed()->where('id', $id)->first();

        if ($menu == null) {
            return redirect()->route('menu.trash')->with('error', 'Không tìm thấy sản phẩm!');
        }

        $menu->restore();


        $menu->status = 1;
        $menu->updated_at = now();
        $menu->updated_by = Auth::id() ?? 1;
        $menu->save();

        return redirect()->route('menu.trash')->with('success', 'Khôi phục thành công!');
    }
}
