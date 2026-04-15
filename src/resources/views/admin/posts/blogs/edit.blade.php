@extends('admin.layouts.layouts')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/posts/blogs/create.css') }}">
@endpush

@section('content')
<div class="main-card">
    <h1 class="main-title news-title">投稿編集</h1>
    <div class="header-link">
        <a href="{{ route('admin.blog.show', $blog->id) }}" class="btn-back">&lt; 記事に戻る</a>
    </div>

    <form action="{{ route('admin.blog.update', $blog->id) }}" method="POST" enctype="multipart/form-data" class="post-form">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>カテゴリー<span class="required">必須</span></label>
            <select name="category_id">
                <option value="">選択してください</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $blog->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>メイン画像</label>
            <div class="current-image" style="margin-bottom: 10px;">
                @if($blog->image_path)
                    <p>現在の画像：</p>
                    <img src="{{ asset($blog->image_path) }}" alt="現在の画像" style="max-width: 200px; height: auto;">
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
            <label>本文<span class="required">必須</span></label>
            <textarea name="content" rows="10">{{ old('content', $blog->content) }}</textarea>
            @error('content')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>クーポン</label>
            <select name="coupon_id">
                <option value="">クーポンなし</option>
                @foreach($coupons as $coupon)
                    <option value="{{ $coupon->id }}" {{ old('coupon_id', $blog->coupon_id) == $coupon->id ? 'selected' : '' }}>
                        {{ $coupon->name }}
                    </option>
                @endforeach
            </select>
            @error('coupon_id')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>メニュー</label>
            <select name="menu_id">
                <option value="">選択してください</option>
                @foreach($menus as $menu)
                    <option value="{{ $menu->id }}" {{ old('menu_id', $blog->menu_id) == $menu->id ? 'selected' : '' }}>
                        {{ $menu->name }}
                    </option>
                @endforeach
            </select>
            @error('menu_id')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-buttons">
            <a href="{{ route('admin.blog.show', $blog->id) }}" class="btn-cancel">キャンセル</a>
            <button type="submit" class="btn-submit">更新する</button>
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