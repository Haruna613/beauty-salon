@extends('admin.layouts.layouts')

@section('title', $blog->title)

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/posts/blogs/show.css') }}">
@endpush

@section('content')
<div class="main-card blog-detail-card">
    <div class="header-group">
        <a href="{{ route('admin.blog.index') }}" class="btn-back">&lt; 一覧に戻る</a>
        <div class="action-buttons">
            <a href="{{ route('admin.blog.edit', $blog->id) }}" class="btn-edit">編集する</a>

            <form action="{{ route('admin.blog.destroy', $blog->id) }}" method="POST" onsubmit="return confirm('本当に削除しますか？');" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete">削除</button>
            </form>
        </div>
    </div>

    <div class="blog-content-wrapper">
        <p class="blog-category">{{ $blog->category->name }}</p>

        @if($blog->image_path)
            <div class="blog-main-image">
                <img src="{{ asset($blog->image_path) }}" alt="">
            </div>
        @endif

        <div class="blog-body">
            {!! nl2br(e($blog->content)) !!}
        </div>

        <div class="blog-item">
            <p class="blog-item-title">使用クーポン</p>
            <p class="blog-coupon">{{ $blog->coupon->name }}</p>
            <p class="blog-item-title">ご利用メニュー</p>
            <p class="blog-menu">{{ $blog->menu->name }}</p>
        </div>

        <div class="blog-footer">
            <span class="blog-date">{{ $blog->created_at->format('Y.m.d') }}</span>
            <span class="blog-staff">担当: {{ $blog->staff->name }}</span>
        </div>
    </div>
</div>
@endsection
