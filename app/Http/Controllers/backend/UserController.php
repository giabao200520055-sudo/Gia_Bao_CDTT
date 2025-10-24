<?php

namespace App\Http\Controllers\backend;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::select([
            'id',
            'name',
            'roles',
            'phone',
            'address',
            'username',
            'password',
            'avatar',
            'status',
        ]);

        if ($request->filled('keyword')) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        if ($request->filled('roles') && $request->roles !== 'all') {
            $query->where('roles', $request->roles);
        }

        $list = $query->orderByDesc('created_at')->paginate(5);

        return view('backend.user.index', compact('list'));
    }


    public function suggest(Request $request)
    {
        $keyword = $request->input('keyword');

        $user = User::where('name', 'like', '%' . $keyword . '%')
            ->select('id', 'name')
            ->limit(8)
            ->get();

        return response()->json($user);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $user = new User();
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->email = $request->email;

        $user->address = $request->address;
        $user->username = $request->username;
        $user->password = Hash::make($request->password);
        $user->roles = $request->roles;

        if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
            $file = $request->file('avatar');
            $extension = $file->getClientOriginalExtension();

            $filename =  Str::of($user->name)->slug('-') . '.' . $extension;
            $avatar_path = public_path('assets/image/user');


            if (!File::exists($avatar_path)) {
                File::makeDirectory($avatar_path, 0755, true);
            }


            $file->move($avatar_path, $filename);


            $user->avatar = $filename;
        }

        $user->status = $request->status;
        $user->created_at =  date('d-m-Y H:i:s');
        $user->created_by = Auth::id() ?? 1;
        $user->save();
        return redirect()->route('user.index')->with('success', 'Thêm thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

        $user = User::find($id);

        if ($user) {
            $userArray = $user->toArray();
        } else {
            return redirect()->route('user.index')->with('error', 'Thành viên không tồn tại');
        }
        return view('backend.user.show', compact('userArray'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::find($id);

        if ($user == null) {
            return redirect()->route('user.index')->with('error', 'Thành viên không tồn tại');
        };


        return view('backend.user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::find($id);

        if ($user == null) {
            return redirect()->route('user.index')->with('error', 'Thành viên không tồn tại');
        };

        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->email = $request->email;

        $user->address = $request->address;
        $user->username = $request->username;
        $user->password = Hash::make($request->password);
        $user->roles = $request->roles;

        if ($request->hasFile('avatar')) {
            // Xóa ảnh cũ nếu có
            $oldPath = public_path('assets/image/user/' . $user->image);
            if ($user->image && File::exists($oldPath)) {
                File::delete($oldPath);
            }

            // Upload ảnh mới
            $file = $request->file('avatar');
            $extension = $file->getClientOriginalExtension();
            $filename =  Str::of($user->name)->slug('-') . '.' . $extension;
            $image_path = public_path('assets/image/user');

            // Tạo thư mục nếu chưa tồn tại
            if (!File::exists($image_path)) {
                File::makeDirectory($image_path, 0755, true);
            }

            $file->move($image_path, $filename);
            $user->avatar = $filename;
        } elseif ($user->image) {
            // Không có ảnh mới, nhưng thay đổi slug => đổi tên file cũ
            $old_image_path = public_path('assets/image/user/' . $user->image);

            if (File::exists($old_image_path)) {
                $extension = pathinfo($user->image, PATHINFO_EXTENSION);
                $newName = $user->slug . '.' . $extension;
                $new_image_path = public_path('assets/image/user/' . $newName);

                // Đổi tên file
                File::move($old_image_path, $new_image_path);
                $user->avatar = $newName;
            }
        }

        $user->status = $request->status;
        $user->updated_at =  date('d-m-Y H:i:s');
        $user->updated_by = Auth::id() ?? 1;
        $user->save();
        return redirect()->route('user.index')->with('success', 'Thêm thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::onlyTrashed()->find($id);
        $image_path = public_path('assets/image/user/' . $user->avatar);

        if ($user == null) {
            return redirect()->route('user.trash')->with('error', 'Thành viên không tồn tại');
        };

        if ($user->forceDelete()) {
            if (File::exists($image_path)) {
                File::delete($image_path);
            }
        };

        return redirect()->route('user.trash')->with('success', 'Đã xóa vĩnh viễn ');
    }

    public function status(string $id)
    {
        $user = User::find($id);
        if (!$user) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Người dùng không tồn tại']);
            }
            return redirect()->route('user.index')->with('error', 'Người dùng không tồn tại');
        }
        $user->status = ($user->status == 1) ? 0 : 1;
        $user->updated_at = date('Y-m-d H:i:s');
        $user->updated_by = Auth::id() ?? 1;
        $user->save();
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'status' => $user->status,
                'message' => 'Cập nhật trạng thái thành công'
            ]);
        }
        

        return redirect()->route('user.index')->with('success', 'Cập nhật trạng thái thành công!');
    }

    public function delete(string $id)
    {
        $user = User::find($id);
        if (!$user) {
            return redirect()->route('user.index')->with('error', 'Thành viên không tồn tại');
        }

        $user->delete();

        return redirect()->route('user.index')->with('success', 'Đã chuyển vào thùng rác!');
    }

    public function trash()
    {
        $list = User::onlyTrashed()
            ->select([
                'id',
                'name',
                'roles',
                'phone',
                'address',
                'email',
                'username',
                'password',
                'avatar',
                'status',

            ])

            ->orderByDesc('created_at')
            ->paginate(5);

        return view('backend.user.trash', compact('list'));
    }

    public function restore(string $id)
    {
        $user = User::onlyTrashed()->where('id', $id)->first();

        if ($user == null) {
            return redirect()->route('user.trash')->with('error', 'Thành viên không tồn tại');
        }

        $user->restore();


        $user->status = 1;
        $user->updated_at = now();
        $user->updated_by = Auth::id() ?? 1;
        $user->save();

        return redirect()->route('user.trash')->with('success', 'Khôi phục thành công!');
    }
}
