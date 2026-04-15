<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\ShopDetailRequest;
use App\Models\ShopDetail;

class ShopDetailController extends Controller
{
    public function index()
    {
        $shopDetailList = ShopDetail::all();
        return view('admin.store.shop-details.shop-detail', compact('shopDetailList'));
    }

    public function edit()
    {
        $shopDetail = ShopDetail::first();

        return view('admin.store.shop-details.edit', compact('shopDetail'));
    }

    public function update(ShopDetailRequest $request)
    {
        $shopDetail = ShopDetail::first();

        $shopDetail->shop_name = $request->shop_name;
        $shopDetail->phone_number = $request->phone_number;
        $shopDetail->postal_code = $request->postal_code;
        $shopDetail->address = $request->address;
        $shopDetail->access = $request->access;
        $shopDetail->business_hours = $request->business_hours;
        $shopDetail->closed_days = $request->closed_days;
        $shopDetail->staff_count = $request->staff_count;
        $shopDetail->seat_count = $request->seat_count;

        $shopDetail->save();

        return redirect()->route('admin.shop-detail.index');
    }
}
