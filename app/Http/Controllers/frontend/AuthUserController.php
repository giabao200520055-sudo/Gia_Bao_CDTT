<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;


class AuthUserController extends Controller
{
    public function login()
    {
        return view('frontend.auth.login');
    }

    // public function doLogin(Request $request)
    // {
    //     $request->validate([
    //         'username' => 'required',
    //         'password' => 'required',
    //     ]);

    //     $username = $request->username;
    //     $password = $request->password;


    //     $credentials = filter_var($username, FILTER_VALIDATE_EMAIL)
    //         ? ['email' => $username]
    //         : ['username' => $username];

    //     $credentials['password'] = $password;


    //     if (Auth::attempt($credentials)) {


    //         return redirect()->route('site.home')->with('success', 'Đăng nhập thành công!');
    //     }

    //     return back()->withInput()->with('error', 'Sai tên đăng nhập hoặc mật khẩu!');
    // }

    public function doLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $username = $request->username;
        $password = $request->password;

        $credentials = filter_var($username, FILTER_VALIDATE_EMAIL)
            ? ['email' => $username]
            : ['username' => $username];

        $credentials['password'] = $password;

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
        
            // Nếu có URL từ localStorage (gửi kèm về), ưu tiên redirect về đó
            if ($request->has('back_to')) {
                return redirect($request->back_to)->with('success', 'Đăng nhập thành công!');
            }
        
            return redirect()->intended(route('site.home'))->with('success', 'Đăng nhập thành công!');
        }
        

        return back()->withInput()->with('error', 'Sai tên đăng nhập hoặc mật khẩu!');
    }


    public function logout()
    {
        Auth::logout(); // Xóa session + auth token
        return redirect()->route('site.home')->with('success', 'Đăng xuất thành công!');
    }

    public function register()
    {
        return view('frontend.register');
    }

    public function doregister(StoreUserRequest $request)
    {
        $user = new User();
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->email = $request->email;

        $user->address = $request->address;
        $user->username = $request->username;
        $user->password = Hash::make($request->password);
        $user->roles = 'customer';

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            if ($file->isValid()) {
                $extension = $file->getClientOriginalExtension();
                $filename = Str::of($user->name)->slug('-') . '.' . $extension;
                $avatar_path = public_path('assets/image/user');

                if (!File::exists($avatar_path)) {
                    File::makeDirectory($avatar_path, 0755, true);
                }

                $file->move($avatar_path, $filename);
                $user->avatar = $filename;
            } else {
                return back()->withErrors(['avatar' => 'Tệp ảnh không hợp lệ hoặc đã bị hỏng']);
            }
        }


        $user->status = 1;
        $user->created_at =  date('d-m-Y H:i:s');
        $user->created_by = Auth::id() ?? 1;
        $user->save();
        return redirect()->route('site.home')->with('success', 'Đăng ký thành công');
    }


    public function info()
    {
        $user = Auth::user();
        return view('frontend.info-user', compact('user'));
    }
}
