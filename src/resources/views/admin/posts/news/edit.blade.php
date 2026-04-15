@extends('admin.layouts.layouts')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/posts/news/create.css') }}">
@endpush

@section('content')
<div class="main-card">
    <h1 class="main-title news-title">投稿編集</h1>
    <div class="header-link">
        <a href="{{ route('admin.news.show', $news->id) }}" class="btn-back">&lt; 記事に戻る</a>
    </div>

    <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data" class="post-form">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>タイトル <span class="required">必須</span></label>
            <textarea name="title" rows="3">{{ old('title', $news->title) }}</textarea>
            @error('title')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>サブタイトル<span class="required">必須</span></label>
            <textarea name="subtitle" rows="3">{{ old('subtitle', $news->subtitle) }}</textarea>
            @error('subtitle')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>メイン画像<span class="required">必須</span></label>
            <div class="current-image" style="margin-bottom: 10px;">
                @if($news->image_path)
                    <p>現在の画像：</p>
                    <img src="{{ asset($news->image_path) }}" alt="現在の画像" style="max-width: 200px; height: auto;">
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
            <label>強調したい説明（割引額など）</label>
            <textarea name="content" rows="3">{{ old('content', $news->content) }}</textarea>
            @error('content')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>本文<span class="required">必須</span></label>
            <textarea name="description" rows="10">{{ old('description', $news->description) }}</textarea>
            @error('description')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-buttons">
            <a href="{{ route('admin.news.show', $news->id) }}" class="btn-cancel">キャンセル</a>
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