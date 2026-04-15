<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ShopDetailRequest extends FormRequest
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
            'shop_name' => 'required|string|max:50',
            
            // 電話番号：必須 + 形式チェック（数字とハイフンを許可）
            'phone_number' => 'required|string|regex:/^[0-9-]+$/|max:20',
            
            // 郵便番号：必須 + 形式チェック（例: 000-0000）
            'postal_code' => 'required|string|regex:/^\d{3}-\d{4}$/',
            
            'address' => 'required|string|max:255',
            
            // アクセス：長くなる可能性があるため500文字程度
            'access' => 'required|string|max:500',
            
            'business_hours' => 'required|string|max:100',
            'closed_days' => 'required|string|max:100',
            
            // スタッフ数・座席数：0以上の整数
            'staff_count' => 'required|integer|min:0',
            'seat_count' => 'required|integer|min:0',
        ];
    }

    public function messages()
    {
        return [
            'shop_name.required' => '名前を入力してください',
            'shop_name.max' => '名前は20文字以内で入力してください',
            'phone_number.required' => '電話番号を入力してください',
            'phone_number.max' => '電話番号は20文字以内で入力してください',
            'postal_code.required' => '郵便番号を入力してください',
            'address.required' => '住所を入力してください',
            'address.max' => '住所は255文字以内で入力してください',
            'access.required' => 'アクセスを入力してください',
            'access.max' => 'アクセスは500文字以内で入力してください',
            'business_hours.required' => '営業時間を入力してください',
            'business_hours.max' => '営業時間は100文字以内で入力してください',
            'closed_days.required' => '休業日を入力してください',
            'closed_days.max' => '休業日は100文字以内で入力してください',
            'staff_count.required' => 'スタッフ数を入力してください',
            'staff_count.integer' => 'スタッフ数は数値で入力してください',
            'staff_count.min' => 'スタッフ数は0以上の数値で入力してください',
            'seat_count.required' => 'スタッフ数を入力してください',
            'seat_count.integer' => 'スタッフ数は数値で入力してください',
            'seat_count.min' => 'スタッフ数は0以上の数値で入力してください',
        ];
    }
}
