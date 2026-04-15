@extends('admin.layouts.layouts')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/store/menus/create.css') }}">
@endpush

@section('content')
<div class="main-card">
    <h1 class="main-title menu-title">メニュー編集</h1>
    <div class="header-link">
        <a href="{{ route('admin.menu.index') }}" class="btn-back">&lt; 一覧に戻る</a>
    </div>

    <form action="{{ route('admin.menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data" class="post-form">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>名前<span class="required">必須</span></label>
            <textarea name="name" required>{{ old('name', $menu->name) }}</textarea>
            @error('name')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>金額<span class="required">必須</span></label>
            <input type="price" value="{{ old('price', $menu->price) }}" name="price"><p>円</p>
            @error('price')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>所要時間<span class="required">必須</span></label>
            <input type="number" value="{{ old('duration', $menu->duration) }}" name="duration"><p>分</p>
            @error('duration')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>説明</label>
            <textarea name="description" rows="3">{{ old('description', $menu->description) }}</textarea>
            @error('description')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>タイプ<span class="required">必須</span></label>
            <select name="is_set">
                <option value="">選択してください</option>
                @foreach($isSetOptions as $value => $label)
                    <option value="{{ $value }}" {{ old('is_set', $menu->is_set) == (string)$value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @error('is_set')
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