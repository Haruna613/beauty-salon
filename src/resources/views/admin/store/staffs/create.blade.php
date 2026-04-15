@extends('admin.layouts.layouts')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/store/staffs/create.css') }}">
@endpush

@section('content')
<div class="main-card">
    <h1 class="main-title staff-title">スタッフ新規追加</h1>
    <div class="header-link">
        <a href="{{ route('admin.staff.index') }}" class="btn-back">&lt; 一覧に戻る</a>
    </div>

    <form action="{{ route('admin.staff.store') }}" method="POST" enctype="multipart/form-data" class="post-form">
        @csrf
        <div class="form-group">
            <label>名前<span class="required">必須</span></label>
            <input name="name" value="{{ old('name') }}">
            @error('name')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>メールアドレス<span class="required">必須</span></label>
            <input name="email" value="{{ old('email') }}">
            @error('email')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>パスワード<span class="required">必須</span></label>
            <input name="password">
            @error('password')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>役職<span class="required">必須</span></label>
            <input name="role" value="{{ old('role') }}">
            @error('role')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>画像<span class="required">必須</span></label>
            <input type="file" name="image" id="image-input" accept="image/*">
            <div id="image-preview" class="image-preview">
                <p>選択された画像がここに表示されます</p>
            </div>
            @error('image')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>メッセージ</label>
            <textarea name="message" rows="3">{{ old('message') }}</textarea>
            @error('message')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>指名料<span class="required">必須</span></label>
            <input type="price" value="{{old('nomination_fee') }}" name="nomination_fee"><p>円</p>
            @error('nomination_fee')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-buttons">
            <a href="{{ route('admin.staff.index') }}" class="btn-cancel">キャンセル</a>
            <button type="submit" class="btn-submit">投稿する</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // 画像プレビュー機能
    document.getElementById('image-input').addEventListener('change', function(e) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('image-preview');
            preview.innerHTML = `<img src="${e.target.result}" style="max-width:100%; height:200px; object-fit:cover; border-radius:8px;">`;
        }
        reader.readAsDataURL(e.target.files[0]);
    });
</script>
@endpush

@endsection