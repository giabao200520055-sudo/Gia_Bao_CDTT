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

class AuthController extends Controller
{
    public function login()
    {
        return view('backend.auth.login');
    }

    public function dologin(Request $request)
    {
        $username = $request->username;
        $password = $request->password;

        // Chuẩn bị mảng credentials
        if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
            $credentials = ['email' => $username];
        } else {
            $credentials = ['username' => $username];
        }

        $credentials['password'] = $password;

        // Thử đăng nhập
        if (Auth::attempt($credentials)) {
            return redirect()
                ->route('admin.dashboard')
                ->with('success', 'Đăng nhập thành công!');
        }

        // Nếu thất bại
        return redirect()
            ->back()
            ->withInput() // giữ lại input username
            ->with('error', 'Đăng nhập thất bại, vui lòng kiểm tra lại!');
    }

    public function logout()
    {
        Auth::logout(); 

       
        return redirect()->route('admin.login');
    }
}
