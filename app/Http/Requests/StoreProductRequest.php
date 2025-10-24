<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            'name' => 'required|unique:product',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp',
            'category_id' => 'required',
            'brand_id' => 'required',
            'price_root' => 'required',
           
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên không được để trống',
            'name.unique' => 'Tên đã tồn tại',

            'thumbnail.image' => 'Không phải hình ảnh hợp lệ',
            'thumbnail.mimes' => 'Định dạng tập tin không đúng (chỉ chấp nhận: jpeg, png, jpg, gif, webp)',

          

            'category_id.required' => 'Chưa chọn danh mục',
            'brand_id.required' => 'Chưa chọn thương hiệu',

            'price_root.required' => 'Giá bán không được để trống',
           
        ];
    }
}
