@extends('admin.layouts.layouts')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/store/staffs/create.css') }}">
@endpush

@section('content')
<div class="main-card">
    <h1 class="main-title staff-title">スタッフ編集</h1>
    <div class="header-link">
        <a href="{{ route('admin.staff.index') }}" class="btn-back">&lt; 一覧に戻る</a>
    </div>

    <form action="{{ route('admin.staff.update', $staff->id) }}" method="POST" enctype="multipart/form-data" class="post-form">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>名前<span class="required">必須</span></label>
            <input name="name" value="{{ old('name', $staff->name) }}">
            @error('name')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>メールアドレス<span class="required">必須</span></label>
            <input name="email" value="{{ old('email', $staff->email) }}">
            @error('email')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>パスワード<span class="required">必須</span></label>
            <input name="password" value="{{ $staff->password }}">
            @error('password')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>役職<span class="required">必須</span></label>
            <input name="role" value="{{ old('role', $staff->role) }}">
            @error('role')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>メイン画像<span class="required">必須</span></label>
            <div class="current-image" style="margin-bottom: 10px;">
                @if($staff->image_path)
                    <p>現在の画像：</p>
                    <img src="{{ asset($staff->image_path) }}" alt="現在の画像" style="max-width: 200px; height: auto;">
                @else
                    <p>画像は登録されていません</p>
                @endif
            </div>

            <input type="file" name="image" id="image-input" accept="image/*">

            <div id="image-preview" class="image-preview" style="margin-top: 10px;">
                <p>新しい画像を選択するとここにプレビューが表示されます</p>
            </div>
            @error('image')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>メッセージ</label>
            <textarea name="message" rows="3">{{ old('message', $staff->message) }}</textarea>
            @error('message')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>指名料<span class="required">必須</span></label>
            <input type="price" value="{{old('nomination_fee', $staff->nomination_fee) }}" name="nomination_fee"><p>円</p>
            @error('nomination_fee')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-buttons">
            <a href="{{ route('admin.staff.index') }}" class="btn-cancel">キャンセル</a>
            <button type="submit" class="btn-submit">更新する</button>
        </div>
    </form>
</div>
@endsection