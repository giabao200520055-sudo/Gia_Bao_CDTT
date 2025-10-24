<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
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
            'title' => 'required|unique:post',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp',
            'detail' => 'required',

        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Tiêu đề không được để trống',
            'detail.required' => 'Nội dung không được để trống',
            'title.unique' => 'Tiêu đề đã tồn tại',
            'thumbnail.image' => 'hình ảnh không hợp lệ',
            'thumbnail.mimes' => 'Định dạng tập tin không đúng (chỉ chấp nhận: jpeg, png, jpg, gif, webp)',

        ];
    }
}
