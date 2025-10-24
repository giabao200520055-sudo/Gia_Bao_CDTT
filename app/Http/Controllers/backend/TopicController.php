<?php

namespace App\Http\Controllers\backend;

use Illuminate\Support\Str;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTopicRequest;
use App\Models\Menu;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TopicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list = Topic::select([
            'id',
            'name',
            'description',
            'status',

        ])

            ->orderByDesc('created_at')
            ->paginate(5);

        return view('backend.topic.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('backend.topic.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTopicRequest $request)
    {
        $topic = new Topic();
        $topic->name = $request->name;
        $topic->slug = Str::of($request->name)->slug('-');
        $topic->description = $request->description;

        $topic->status = $request->status;
        $topic->created_at = date('Y-m-d H:i:s');
        $topic->created_by = Auth::id() ?? 1;
        $topic->save();
        return redirect()->route('topic.create')->with('success', 'Thêm thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $topic = Topic::find($id);

        if ($topic) {
            $topicArray = $topic->toArray();
        } else {
            return redirect()->route('topic.index')->with('error', 'Chủ đề không tồn tại');
        }
        return view('backend.topic.show', compact('topicArray'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $topic = Topic::find($id);


        if ($topic == null) {
            return redirect()->route('topic.index')->with('error', 'Chủ đề không tồn tại');
        };


        return view('backend.topic.edit', compact('topic'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $topic = Topic::find($id);
        if ($topic == null) {
            return redirect()->route('topic.index')->with('error', 'Chủ đề không tồn tại');
        };

        $topic->name = $request->name;
        $topic->slug = Str::of($request->name)->slug('-');
        $topic->description = $request->description;

        $topic->status = $request->status;
        $topic->created_at = date('Y-m-d H:i:s');
        $topic->created_by = Auth::id() ?? 1;
        $topic->save();
        return redirect()->route('topic.index')->with('success', 'Thêm thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $topic = topic::onlyTrashed()->find($id);

        $menu = Menu::withTrashed()
        ->where([['table_id', $id], ['type', '=', 'topic']])
        ->first();
        
        $image_path = public_path('assets/image/topic/' . $topic->image);

        if ($topic == null) {
            return redirect()->route('topic.trash')->with('error', 'Chủ đề không tồn tại');
        };

        $topic->forceDelete();
        
        if ($menu) {
            $menu->forceDelete();
        }

        return redirect()->route('topic.trash')->with('success', 'Đã xóa vĩnh viễn ');
    }

    public function status(string $id)
    {
        $topic = Topic::find($id);
        if (!$topic) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Không tìm thấy bài viết']);
            }
            return redirect()->route('topic.index')->with('error', 'Không tìm thấy bài viết');
        }
        $topic->status = ($topic->status == 1) ? 0 : 1;
        $topic->updated_at = date('Y-m-d H:i:s');
        $topic->updated_by = Auth::id() ?? 1;
        $topic->save();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'status' => $topic->status,
                'message' => 'Cập nhật thành công'
            ]);
        }
        
        return redirect()->route('topic.index')->with('success', 'Đã cập nhật trạng thái');
    }

    public function delete(string $id)
    {
        $topic = Topic::find($id);
        if (!$topic) {
            return redirect()->route('topic.index')->with('error', 'Chủ đề không tồn tại');
        }

        $topic->delete();

        return redirect()->route('topic.index')->with('success', 'Đã chuyển vào thùng rác!');
    }

    public function trash()
    {
        $list = Topic::onlyTrashed()
            ->select([
                'id',
                'name',
                'description',
                'status',

            ])

            ->orderByDesc('created_at')
            ->paginate(5);

        return view('backend.topic.trash', compact('list'));
    }

    public function restore(string $id)
    {
        $topic = Topic::onlyTrashed()->where('id', $id)->first();

        if ($topic == null) {
            return redirect()->route('topic.trash')->with('error', 'Chủ đề không tồn tại');
        }

        $topic->restore();


        $topic->status = 0;
        $topic->updated_at = now();
        $topic->updated_by = Auth::id() ?? 1;
        $topic->save();

        return redirect()->route('topic.trash')->with('success', 'Khôi phục thành công!');
    }
}
