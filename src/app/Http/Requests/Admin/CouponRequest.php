<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CouponRequest extends FormRequest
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
            'discount_amount' => 'required|integer|min:0',
            'scope_type' => 'required|in:all,set_only,single_only,menu_specific',
            'target_type' => 'required|in:all,first,repeat',
            'menu_id' => 'nullable|exists:menus,id',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => '名前を入力してください',
            'name.max' => '名前は50文字以内で入力してください',
            'discount_amount.required' => '金額を入力してください',
            'discount_amount.integer' => '金額は数値で入力してください',
            'discount_amount.min' => '金額は0以上の数値で入力してください',
            'scope_type.required' => '対象タイプを選択してください',
            'target_type.required' => '対象者を選択してください',
        ];
    }
}
