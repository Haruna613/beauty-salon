<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class NewsRequest extends FormRequest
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
            // 必須項目かつ文字数制限
            'title' => 'required|string|max:50',
            'subtitle' => 'required|string|max:50', // サブタイトルは少し余裕を持たせることが多いです

            // 内容は必須（空っぽで投稿できないように）
            'content' => 'nullable|string|max:100', // 本文が30字だと短すぎるため増やしました
            'description' => 'required|string|max:1000',

            // 画像のバリデーション
            // nullable: 必須でない場合 / image: 画像ファイルか / mimes: 拡張子指定 / max: 2MBまで
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'タイトルを入力してください',
            'title.max' => 'タイトルは50文字以内で入力してください',
            'subtitle.required' => 'サブタイトルを入力してください',
            'subtitle.max' => 'サブタイトルは50文字以内で入力してください',
            'content.max' => '説明は100文字以内で入力してください',
            'description.required' => '本文を入力してください',
            'description.max' => '本文は1000文字以内で入力してください',
            'image.image' => '画像ファイルはjpeg、png、jpgの形式で選択してください',
            'image.mimes' => '画像ファイルはjpeg、png、jpgの形式で選択してください',
            'image.max' => '画像ファイルは2MB以下で選択してください'
        ];
    }
}
