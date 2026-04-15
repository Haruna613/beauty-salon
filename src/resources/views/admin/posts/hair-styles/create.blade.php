@extends('admin.layouts.layouts')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/posts/hair-styles/create.css') }}">
@endpush

@section('content')
<div class="main-card">
    <h1 class="main-title hair-style-title">ヘアスタイル新規投稿</h1>
    <div class="header-link">
        <a href="{{ route('admin.hair-style.index') }}" class="btn-back">&lt; 一覧に戻る</a>
    </div>

    <form action="{{ route('admin.hair-style.store') }}" method="POST" enctype="multipart/form-data" class="post-form">
        @csrf
        <div class="form-group">
            <label>タグ（複数選択可）<span class="required">必須</span></label>
            <div class="tag-checkbox-group">
                @foreach($tags as $tag)
                    <label>
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                            {{ (is_array(old('tags')) && in_array($tag->id, old('tags'))) ? 'checked' : '' }}>
                        {{ $tag->name }}
                    </label>
                @endforeach
            </div>
            @error('tag')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>メイン画像</label>
            <input type="file" name="image" id="image-input" accept="image/*">
            <div id="image-preview" class="image-preview">
                <p>選択された画像がここに表示されます</p>
            </div>
            @error('image')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>本文 <span class="required">必須</span></label>
            <textarea name="description" rows="10">{{ old('description') }}</textarea>
            @error('description')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-buttons">
            <a href="{{ route('admin.hair-style.index') }}" class="btn-cancel">キャンセル</a>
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