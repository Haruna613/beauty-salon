@extends('admin.layouts.layouts')

@section('content')
<div class="main-card">
    <h1 class="main-title news-title">ニュース新規投稿</h1>

    <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="post-form">
        @csrf
        <div class="form-group">
            <label>タイトル <span class="required">必須</span></label>
            <input type="text" name="title" required value="{{ old('title') }}">
        </div>

        <div class="form-group">
            <label>サブタイトル</label>
            <input type="text" name="subtitle" value="{{ old('subtitle') }}">
        </div>

        <div class="form-group">
            <label>メイン画像</label>
            <input type="file" name="image" id="image-input" accept="image/*">
            <div id="image-preview" class="image-preview">
                <p>選択された画像がここに表示されます</p>
            </div>
        </div>

        <div class="form-group">
            <label>短い説明文（一覧に表示されます）</label>
            <textarea name="content" rows="3">{{ old('content') }}</textarea>
        </div>

        <div class="form-group">
            <label>本文<span class="required">必須</span></label>
            <textarea name="description" rows="10" required>{{ old('description') }}</textarea>
        </div>

        <div class="form-buttons">
            <a href="{{ route('admin.news.index') }}" class="btn-back">キャンセル</a>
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
