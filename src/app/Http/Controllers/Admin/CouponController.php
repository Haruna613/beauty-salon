<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\CouponRequest;
use App\Models\Coupon;
use App\Models\Menu;

class CouponController extends Controller
{
    public function index()
    {
        $couponList = Coupon::all();

        return view('admin.store.coupons.coupon', compact('couponList'));
    }

    public function create()
    {
        $scopeTypeOptions = [
            'all' => '全てのメニュー',
            'set_only' => 'セットメニューのみ',
            'single_only' => '単品メニューのみ',
            'menu_specific' => '特定のメニュー限定'
        ];

        $targetTypeOptions = [
            'first' => '初来店の方',
            'repeat' => '再来店の方',
            'all' => '全ての方'
        ];

        $menus = Menu::all();

        return view('admin.store.coupons.create', compact('scopeTypeOptions', 'targetTypeOptions', 'menus'));
    }

    public function store(CouponRequest $request)
    {
        $coupon = new Coupon;

        $coupon->name = $request->name;
        $coupon->discount_amount = $request->discount_amount;
        $coupon->scope_type = $request->scope_type;
        $coupon->target_type = $request->target_type;
        $coupon->menu_id = $request->menu_id;

        $coupon->save();

        return redirect()->route('admin.coupon.index');
    }

    public function edit($id)
    {
        $coupon = Coupon::findOrFail($id);
        $menus = Menu::all();
        $scopeTypeOptions = [
            'all' => '全てのメニュー',
            'set_only' => 'セットメニューのみ',
            'single_only' => '単品メニューのみ',
            'menu_specific' => '特定のメニュー限定'
        ];

        $targetTypeOptions = [
            'first' => '初来店の方',
            'repeat' => '再来店の方',
            'all' => '全ての方'
        ];

        return view('admin.store.coupons.edit', compact('coupon', 'menus', 'scopeTypeOptions', 'targetTypeOptions'));
    }

    public function update(CouponRequest $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $coupon->name = $request->name;
        $coupon->discount_amount = $request->discount_amount;
        $coupon->scope_type = $request->scope_type;
        $coupon->target_type = $request->target_type;
        $coupon->menu_id = $request->menu_id;

        $coupon->save();

        return redirect()->route('admin.coupon.index');
    }

    public function destroy($id)
    {
        $coupon = Coupon::findOrFail($id);

        $coupon->delete();

        return redirect()->route('admin.coupon.index');
    }
}
