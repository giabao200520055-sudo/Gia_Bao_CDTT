<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required',

            'email' => 'required|unique:user|email',
            'phone' => 'required|unique:user|digits:10',
            'username' => 'required|unique:user',
            'password' => 'required',
            'avatar' => 'required',
            'address' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập họ tên.',

            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email đã tồn tại.',

            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'phone.digits' => 'Số điện thoại phải gồm đúng 10 chữ số.',
            'phone.unique' => 'Số điện thoại đã tồn tại.',


            'username.required' => 'Vui lòng nhập tên đăng nhập.',
            'username.unique' => 'Tên đăng nhập đã tồn tại.',

            'password.required' => 'Vui lòng nhập mật khẩu.',

            'avatar.required' => 'Vui lòng chọn ảnh đại diện.',

            'address.required' => 'Vui lòng nhập địa chỉ.',
        ];
    }
}
