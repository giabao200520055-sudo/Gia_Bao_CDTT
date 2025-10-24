<?php

namespace App\Http\Controllers\backend;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Models\{
    Menu,
    Topic,
    Post,
};
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list = Post::select([
            'post.id',
            'post.title',
            'post.detail',
            'post.thumbnail',
            'post.type',
            'post.description',
            'topic.name as topic_name',


            'post.status',
        ])
            ->join('topic', 'post.topic_id', '=', 'topic.id')
            ->orderByDesc('post.created_at')
            ->paginate(5);

        return view('backend.post.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $listTopic = Topic::get();
        return view('backend.post.create', compact('listTopic'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $post = new Post();
        $post->title = $request->title;
        $post->slug = Str::of($request->title)->slug('-');
        $post->detail = $request->detail;
        $post->description = $request->description;
        $post->topic_id = $request->topic_id;
        $post->type = $request->type;

        if ($request->hasFile('thumbnail') && $request->file('thumbnail')->isValid()) {
            $file = $request->file('thumbnail');
            $extension = $file->getClientOriginalExtension();

            $filename = $post->slug . '.' . $extension;
            $thumbnail_path = public_path('assets/image/post');


            if (!File::exists($thumbnail_path)) {
                File::makeDirectory($thumbnail_path, 0755, true);
            }


            $file->move($thumbnail_path, $filename);


            $post->thumbnail = $filename;
        }

        $post->status = $request->status;
        $post->created_at =  date('d-m-Y H:i:s');
        $post->created_by = Auth::id() ?? 1;
        $post->save();
        return redirect()->route('post.index')->with('success', 'Đã thêm bài viết');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::find($id);

        if ($post) {
            $postArray = $post->toArray();
        } else {
            return redirect()->route('post.index')->with('error', 'Bài viết không tồn tại');
        }
        return view('backend.post.show', compact('postArray'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post = Post::find($id);
        $listTopic = Topic::select([
            'id',
            'name',
        ])
            ->get();
        if ($post == null) {
            return redirect()->route('post.index')->with('error', 'post không tồn tại');
        };
        return view('backend.post.edit', compact('post', 'listTopic'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $post = Post::find($id);

        if ($post == null) {
            return redirect()->route('post.index')->with('error', 'Bài viết không tồn tại');
        };

        $post->title = $request->title;
        $post->slug = Str::of($request->title)->slug('-');
        $post->detail = $request->detail;
        $post->description = $request->description;
        $post->topic_id = $request->topic_id;
        $post->type = $request->type;


        if ($request->hasFile('thumbnail')) {
            // Xóa ảnh cũ nếu có
            $oldPath = public_path('assets/thumbnail/post/' . $post->thumbnail);
            if ($post->thumbnail && File::exists($oldPath)) {
                File::delete($oldPath);
            }

            // Upload ảnh mới
            $file = $request->file('thumbnail');
            $extension = $file->getClientOriginalExtension();
            $filename = $post->slug . '.' . $extension;
            $thumbnail_path = public_path('assets/image/post');

            // Tạo thư mục nếu chưa tồn tại
            if (!File::exists($thumbnail_path)) {
                File::makeDirectory($thumbnail_path, 0755, true);
            }

            $file->move($thumbnail_path, $filename);
            $post->thumbnail = $filename;
        } elseif ($post->thumbnail) {
            // Không có ảnh mới, nhưng thay đổi slug => đổi tên file cũ
            $old_thumbnail_path = public_path('assets/image/post/' . $post->thumbnail);

            if (File::exists($old_thumbnail_path)) {
                $extension = pathinfo($post->thumbnail, PATHINFO_EXTENSION);
                $newName = $post->slug . '.' . $extension;
                $new_thumbnail_path = public_path('assets/image/post/' . $newName);

                // Đổi tên file
                File::move($old_thumbnail_path, $new_thumbnail_path);
                $post->thumbnail = $newName;
            }
        }

        $post->status = $request->status;
        $post->updated_at = date('d-m-Y H:i:s');
        $post->updated_by = Auth::id() ?? 1;
        $post->save();
        return redirect()->route('post.index')->with('success', 'Đã cập nhật bài viết');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::onlyTrashed()->find($id);

        $menu = Menu::withTrashed()
        ->where([['table_id', $id], ['type', '=', 'page']])
        ->first();
        
        $image_path = public_path('assets/image/post/' . $post->image);

        if ($post == null) {
            return redirect()->route('post.trash')->with('error', 'bài viết không tồn tại');
        };

        if ($post->forceDelete()) {
            if (File::exists($image_path)) {
                File::delete($image_path);
            }
        };

        if ($menu) {
            $menu->forceDelete();
        }

        return redirect()->route('post.trash')->with('success', 'Đã xóa vĩnh viễn ');
    }

    public function status(string $id)
    {
        $post = Post::find($id);
        if (!$post) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Không tìm thấy bài viết']);
            }
            return redirect()->route('post.index')->with('error', 'Không tìm thấy bài viết');
        }
        $post->status = ($post->status == 1) ? 0 : 1;
        $post->updated_at = date('Y-m-d H:i:s');
        $post->updated_by = Auth::id() ?? 1;
        $post->save();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'status' => $post->status,
                'message' => 'Cập nhật thành công'
            ]);
        }
        
        return redirect()->route('post.index')->with('success', 'Đã cập nhật trạng thái');
    }

    public function delete(string $id)
    {
        $post = Post::find($id);
        if (!$post) {
            return redirect()->route('post.index')->with('error', 'Bài viết không tồn tại');
        }

        $post->delete();

        return redirect()->route('post.index')->with('success', 'Đã chuyển vào thùng rác!');
    }

    public function trash()
    {
        $list = Post::onlyTrashed()
            ->select([
                'post.id',
                'post.title',
                'post.detail',
                'post.thumbnail',
                'post.type',
                'post.description',
                'topic.name as topic_name',


                'post.status',
            ])
            ->join('topic', 'post.topic_id', '=', 'topic.id')
            ->orderByDesc('post.created_at')
            ->paginate(5);

        return view('backend.post.trash', compact('list'));
    }

    public function restore(string $id)
    {
        $post = Post::onlyTrashed()->where('id', $id)->first();

        if ($post == null) {
            return redirect()->route('post.trash')->with('error', 'Bài viết không tồn tại');
        }

        $post->restore();


        $post->status = 0;
        $post->updated_at = now();
        $post->updated_by = Auth::id() ?? 1;
        $post->save();

        return redirect()->route('post.trash')->with('success', 'Đã khôi phục bài viết');
    }
}
