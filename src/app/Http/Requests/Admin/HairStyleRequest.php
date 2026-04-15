<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class HairStyleRequest extends FormRequest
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
            'description' => 'required|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tag' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'description.required' => '本文を入力してください。',
            'description.max' => '本文は1000字以内で入力してください',
            'image.image' => '画像ファイルはjpeg、png、jpgの形式で選択してください',
            'image.mimes' => '画像ファイルはjpeg、png、jpgの形式で選択してください',
            'image.max' => '画像ファイルは2MB以下で選択してください',
            'tag.required' => 'タグを選択してください'
        ];
    }
}
