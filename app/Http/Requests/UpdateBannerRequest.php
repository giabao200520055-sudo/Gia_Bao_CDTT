<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateBannerRequest extends FormRequest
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
        $id = $this->route('banner'); // hoặc $this->id nếu đặt route như vậy

        return [
            'name' => [
                'required',
                Rule::unique('banner')->ignore($id), // bỏ qua chính nó
            ],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp', // không bắt buộc phải có
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên không được để trống',
            'name.unique' => 'Tên đã tồn tại',
            'image.image' => 'hình ảnh không hợp lệ',
            'image.mimes' => 'Định dạng tập tin không đúng (chỉ chấp nhận: jpeg, png, jpg, gif, webp)',
        ];
    }
}
