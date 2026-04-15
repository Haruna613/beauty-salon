@extends('admin.layouts.layouts')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/store/coupons/create.css') }}">
@endpush

@section('content')
<div class="main-card">
    <h1 class="main-title coupon-title">クーポン編集</h1>
    <div class="header-link">
        <a href="{{ route('admin.coupon.index') }}" class="btn-back">&lt; 一覧に戻る</a>
    </div>

    <form action="{{ route('admin.coupon.update', $coupon->id) }}" method="POST" enctype="multipart/form-data" class="post-form">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>名前<span class="required">必須</span></label>
            <textarea name="name">{{ old('name', $coupon->name) }}</textarea>
            @error('name')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>割引額<span class="required">必須</span></label>
            <input type="price" value="{{ old('discount_amount', $coupon->discount_amount) }}" name="discount_amount"><p>円</p>
            @error('discount_amount')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>対象タイプ<span class="required">必須</span></label>
            <select name="scope_type">
                <option value="">選択してください</option>
                @foreach($scopeTypeOptions as $value => $label)
                    <option value="{{ $value }}" {{ old('scope_type', $coupon->scope_type) == (string)$value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('scope_type')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>対象者<span class="required">必須</span></label>
            <select name="target_type">
                <option value="">選択してください</option>
                @foreach($targetTypeOptions as $value => $label)
                    <option value="{{ $value }}" {{ old('target_type', $coupon->target_type) == (string)$value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('target_type')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>対象メニュー（1つ選択）</label>
            <div class="menu-select-group">
                @foreach($menus as $menu)
                    <label>
                        <input type="radio" name="menu_id" value="{{ $menu->id }}"
                            {{ old('menu_id', $coupon->menu_id) == $menu->id ? 'checked' : '' }}>
                        {{ $menu->name }}
                    </label>
                @endforeach
                <label>
                    <input type="radio" name="menu_id" value="" {{ old('menu_id', $coupon->menu_id) == '' ? 'checked' : '' }}>
                    指定なし（全メニュー）
                </label>
            </div>
            @error('menu_id')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-buttons">
            <a href="{{ route('admin.menu.index') }}" class="btn-cancel">キャンセル</a>
            <button type="submit" class="btn-submit">更新する</button>
        </div>
    </form>
</div>
@endsection