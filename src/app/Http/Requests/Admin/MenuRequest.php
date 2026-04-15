<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class MenuRequest extends FormRequest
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
            'duration' => 'required|integer|min:1',
            'description' => 'nullable|string|max:400',
            'is_set' => 'required|in:0,1',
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
            'duration.required' => '所要時間を入力してください',
            'duration.integer' => '所要時間は数値で入力してください',
            'duration.min' => '所要時間は1以上の数値で入力してください',
            'description.max' => '説明は400字以内で入力してください',
            'is_set.required' => 'タイプを入力してください',
        ];
    }
}
