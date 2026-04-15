<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StaffRequest extends FormRequest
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
            'name' => 'required|string|max:20',
            'role' => 'required|string|max:20',
            'message' => 'nullable|string|max:500',
            'nomination_fee' => 'required|integer|min:0',
            ];

            // 2. 「新規追加」か「更新」かで、違う部分だけ書き換える
            if ($this->isMethod('POST')) {
                // --- 新規追加時 (POST) ---
                $rules['email'] = 'required|email|unique:staffs,email';
                $rules['password'] = 'required|string|min:8';
                $rules['image'] = 'required|image|mimes:jpeg,png,jpg|max:2048';
                
            } else {
                // --- 更新時 (PUT / PATCH) ---
                // 自分のIDを除外して重複チェック（そうしないと自分のメアドでエラーになる）
                $rules['email'] = 'required|email|unique:staffs,email,' . $this->route('id');
                
                // パスワードは「入力があった時だけ」チェックする（空なら変更なし）
                $rules['password'] = 'nullable|string|min:8';
                
                // 画像も「新しく選んだ時だけ」チェックする
                $rules['image'] = 'nullable|image|mimes:jpeg,png,jpg|max:2048';
            }

            return $rules;

    }

    public function messages()
    {
        return [
            'name.required' => '名前を入力してください',
            'name.max' => '名前は20文字以内で入力してください',
            'email.required' => 'メールアドレスを入力してください',
            'email.email' => 'メールアドレスはメール形式で入力してください',
            'email.unique' => 'このメールアドレスは使用できません',
            'password.required' => 'パスワードを入力してください',
            'password.min' => 'パスワードは8文字以上で入力してください',
            'role.required' => '役職を入力してください',
            'role.max' => '役職は20文字以内で入力してください',
            'image.required' => '画像ファイルを選択してください',
            'image.image' => '画像ファイルはjpeg、png、jpgの形式で選択してください',
            'image.mimes' => '画像ファイルはjpeg、png、jpgの形式で選択してください',
            'image.max' => '画像ファイルは2MB以下で選択してください',
            'message.max' => 'メッセージは500文字以下で入力してください',
            'nomination_fee.required' => '指名料を入力してください',
            'nomination_fee.integer' => '指名料は数値で入力してください',
            'nomination_fee.min' => '指名料は0以上の数値で入力してください'
        ];
    }
}
