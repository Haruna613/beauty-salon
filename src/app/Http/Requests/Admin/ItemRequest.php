<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:50',
            'price' => 'required|integer|min:0',
            'description' => 'nullable|string|max:400',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => '名前を入力してください',
            'name.max' => '名前は50文字以内で入力してください',
            'price.required' => '金額を入力してください',
            'price.integer' => '金額は数値で入力してください',
            'price.min' => '金額は0以上の数値で入力してください',
            'description.max' => '説明は400字以内で入力してください',
            'image.image' => '画像ファイルはjpeg、png、jpgの形式で選択してください',
            'image.mimes' => '画像ファイルはjpeg、png、jpgの形式で選択してください',
            'image.max' => '画像ファイルは2MB以下で選択してください'
        ];
    }
}
