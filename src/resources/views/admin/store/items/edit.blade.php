@extends('admin.layouts.layouts')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/store/items/create.css') }}">
@endpush

@section('content')
<div class="main-card">
    <h1 class="main-title item-title">商品編集</h1>
    <div class="header-link">
        <a href="{{ route('admin.item.index') }}" class="btn-back">&lt; 一覧に戻る</a>
    </div>

    <form action="{{ route('admin.item.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="post-form">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>名前<span class="required">必須</span></label>
            <input name="name" value="{{ old('name', $item->name) }}">
            @error('name')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>金額<span class="required">必須</span></label>
            <div class="price-input-container">
                <input type="price" name="price" value="{{ old('price' , $item->price) }}">
                <span class="unit">円</span>
            </div>
            @error('price')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>説明</label>
            <textarea name="description" rows="3">{{ old('description', $item->description) }}</textarea>
            @error('description')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>メイン画像</label>
            <div class="current-image" style="margin-bottom: 10px;">
                @if($item->image_path)
                    <p>現在の画像：</p>
                    <img src="{{ asset($item->image_path) }}" alt="現在の画像" style="max-width: 200px; height: auto;">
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

        <div class="form-buttons">
            <a href="{{ route('admin.item.index') }}" class="btn-cancel">キャンセル</a>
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