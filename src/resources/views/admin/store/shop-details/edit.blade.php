@extends('admin.layouts.layouts')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/store/shop-details/edit.css') }}">
@endpush

@section('content')
<div class="main-card">
    <h1 class="main-title shop-detail-title">店舗情報編集</h1>
    <div class="header-link">
        <a href="{{ route('admin.shop-detail.index') }}" class="btn-back">&lt; 一覧に戻る</a>
    </div>

    <form action="{{ route('admin.shop-detail.update') }}" method="POST" enctype="multipart/form-data" class="post-form">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>店舗名<span class="required">必須</span></label>
            <input type="name" value="{{ old('shop_name', $shopDetail->shop_name) }}" name="shop_name">
            @error('shop_name')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>電話番号<span class="required">必須</span></label>
            <input type="text" value="{{ old('phone_number', $shopDetail->phone_number) }}" name="phone_number">
            @error('phone_number')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>郵便番号<span class="required">必須</span></label>
            <input type="text" value="{{ old('postal_code', $shopDetail->postal_code) }}" name="postal_code">
            @error('postal_code')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>住所<span class="required">必須</span></label>
            <textarea name="address" rows="3">{{ old('address', $shopDetail->address) }}</textarea>
            @error('address')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>アクセス<span class="required">必須</span></label>
            <textarea name="access" rows="5">{{ old('access', $shopDetail->access) }}</textarea>
            @error('access')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>営業時間<span class="required">必須</span></label>
            <input type="text" value="{{ old('business_hours', $shopDetail->business_hours) }}" name="business_hours">
            @error('business_hours')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>休業日<span class="required">必須</span></label>
            <input type="text" value="{{ old('closed_days', $shopDetail->closed_days) }}" name="closed_days">
            @error('closed_days')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>スタッフ数<span class="required">必須</span></label>
            <input type="text" value="{{ old('staff_count', $shopDetail->staff_count) }}" name="staff_count">
            @error('staff_count')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>座席数<span class="required">必須</span></label>
            <input type="text" value="{{ old('seat_count', $shopDetail->seat_count) }}" name="seat_count">
            @error('seat_count')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-buttons">
            <a href="{{ route('admin.shop-detail.index') }}" class="btn-cancel">キャンセル</a>
            <button type="submit" class="btn-submit">更新する</button>
        </div>
    </form>
</div>
@endsection