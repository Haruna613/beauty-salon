<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BlogRequest extends FormRequest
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
            'content' => 'required|string|max:10000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'category_id' => 'required|exists:categories,id',
            'coupon_id' => 'nullable|exists:coupons,id',
            'menu_id' => 'nullable|exists:menus,id',
        ];
    }

    public function messages()
    {
        return [
            'content.required' => '本文を入力してください。',
            'content.max' => '本文は10000字以内で入力してください',
            'image.image' => '画像ファイルはjpeg、png、jpgの形式で選択してください',
            'image.mimes' => '画像ファイルはjpeg、png、jpgの形式で選択してください',
            'image.max' => '画像ファイルは2MB以下で選択してください',
            'category_id.required' => 'カテゴリーを選択してください'
        ];
    }
}
