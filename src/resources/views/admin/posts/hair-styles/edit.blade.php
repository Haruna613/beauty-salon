@extends('admin.layouts.layouts')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/posts/hair-styles/create.css') }}">
@endpush

@section('content')
<div class="main-card">
    <h1 class="main-title news-title">投稿編集</h1>
    <div class="header-link">
        <a href="{{ route('admin.hair-style.show', $hairStyle->id) }}" class="btn-back">&lt; 記事に戻る</a>
    </div>

    <form action="{{ route('admin.hair-style.update', $hairStyle->id) }}" method="POST" enctype="multipart/form-data" class="post-form">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>タグ（複数選択可）<span class="required">必須</span></label>
            <div class="tag-checkbox-group">
                @foreach($tags as $tag)
                    <label>
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                            @if(is_array(old('tags', $hairStyle->tags->pluck('id')->toArray())) && in_array($tag->id, old('tags', $hairStyle->tags->pluck('id')->toArray())))
                                checked
                            @endif
                        >
                        {{ $tag->name }}
                    </label>
                @endforeach
            </div>
            @error('tag')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>メイン画像<span class="required">必須</span></label>
            <div class="current-image" style="margin-bottom: 10px;">
                @if($hairStyle->image_path)
                    <p>現在の画像：</p>
                    <img src="{{ asset($hairStyle->image_path) }}" alt="現在の画像" style="max-width: 200px; height: auto;">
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
            <label>本文 <span class="required">必須</span></label>
            <textarea name="description" rows="10">{{ old('description', $hairStyle->description) }}</textarea>
            @error('description')
                <span class="error-text" style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-buttons">
            <a href="{{ route('admin.hair-style.show', $hairStyle->id) }}" class="btn-cancel">キャンセル</a>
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