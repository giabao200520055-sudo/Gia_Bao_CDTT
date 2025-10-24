<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMenuRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Cho phép request
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'position' => 'required|in:mainmenu,footer',
            'parent_id' => 'required|integer|min:0',
           
        ];

        // Nếu là custom thì validate thêm name & link
        if ($this->input('type') === 'custom') {
            $rules['name'] = 'required|string|max:255';
            $rules['link'] = 'required|string|max:1000';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'position.required' => 'Vui lòng chọn vị trí hiển thị.',
            'position.in' => 'Giá trị vị trí không hợp lệ.',

            'parent_id.required' => 'Vui lòng chọn menu cha.',
            'parent_id.integer' => 'ID menu cha phải là số.',
            'parent_id.min' => 'ID menu cha không hợp lệ.',

        

            'name.required' => 'Vui lòng nhập tên menu.',
            'name.max' => 'Tên menu tối đa 255 ký tự.',

            'link.required' => 'Vui lòng nhập liên kết.',
            'link.max' => 'Liên kết tối đa 1000 ký tự.',
        ];
    }
}
