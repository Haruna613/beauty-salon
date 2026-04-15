@extends('admin.layouts.layouts')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/posts/news/create.css') }}">
@endpush

@section('content')
<div class="main-card">
    <h1 class="main-title news-title">ニュース新規投稿</h1>
    <div class="header-link">
        <a href="{{ route('admin.news.index') }}" class="btn-back">&lt; 一覧に戻る</a>
    </div>

    <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="post-form">
        @csrf
        <div class="form-group">
            <label>タイトル <span class="required">必須</span></label>
            <textarea name="title" rows="3">{{ old('title') }}</textarea>
            @error('title')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>サブタイトル<span class="required">必須</span></label>
            <textarea name="subtitle" rows="3">{{ old('subtitle') }}</textarea>
            @error('subtitle')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>メイン画像<span class="required">必須</span></label>
            <input type="file" name="image" id="image-input" accept="image/*">
            <div id="image-preview" class="image-preview">
                <p>選択された画像がここに表示されます</p>
            </div>
            @error('image')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>強調したい説明（割引額など）</label>
            <textarea name="content" rows="3">{{ old('content') }}</textarea>
            @error('content')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>本文<span class="required">必須</span></label>
            <textarea name="description" rows="10">{{ old('description') }}</textarea>
            @error('description')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-buttons">
            <a href="{{ route('admin.news.index') }}" class="btn-cancel">キャンセル</a>
            <button type="submit" class="btn-submit">投稿する</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // 画像プレビュー機能
    document.getElementById('image-input').addEventListener('change', function(changeEvent) {
        const reader = new FileReader();
        reader.onload = function(loadEvent) {
            const preview = document.getElementById('image-preview');
            preview.innerHTML = `<img src="${loadEvent.target.result}" style="max-width:100%; height:200px; object-fit:cover; border-radius:8px;">`;
        }
        reader.readAsDataURL(changeEvent.target.files[0]);
    });
</script>
@endpush
@endsection
