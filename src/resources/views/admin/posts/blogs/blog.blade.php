@extends('admin.layouts.layouts')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/posts/blogs/blog.css') }}">
@endpush

@section('content')
<div class="blog-container">
    <div class="header-container">
        <h1 class="main-title blog-title">ブログ一覧</h1>
        <a href="{{ route('admin.blog.create') }}" class="btn-create">＋ 新規投稿</a>
    </div>

    <div class="table-controls">
        <div class="pagination-simple">
            @if ($blogList->lastPage() > 1)
                @if ($blogList->onFirstPage())
                    <span class="disabled">&laquo;</span>
                @else
                    <a href="{{ $blogList->previousPageUrl() }}">&laquo;</a>
                @endif

                @for ($i = 1; $i <= $blogList->lastPage(); $i++)
                    <a href="{{ $blogList->url($i) }}" class="{{ ($blogList->currentPage() == $i) ? 'active' : '' }}">
                        {{ $i }}
                    </a>
                @endfor

                @if ($blogList->hasMorePages())
                    <a href="{{ $blogList->nextPageUrl() }}">&raquo;</a>
                @else
                    <span class="disabled">&raquo;</span>
                @endif
            @endif
        </div>
    </div>

    <div class="main-card blog-list-card">
        <div class="blog-grid">
            @foreach($blogList as $blog)
            <a href="{{ route('admin.blog.show', $blog->id) }}" class="blog-item-card">
                <div class="blog-image">
                    @if($blog->image_path)
                        <img src="{{ asset($blog->image_path) }}" alt="">
                    @else
                        <div class="no-image">No Image</div>
                    @endif
                </div>
                <div class="blog-content">
                    <p class="blog-item-content">{{ $blog->content }}</p>
                    <p class="blog-category">{{ $blog->category->name }}</p>
                    <p class="blog-coupon">{{ $blog->coupon->name ?? 'クーポンなし' }}</p>
                    <p class="blog-menu">{{ $blog->menu->name }}</p>
                    <div class="blog-footer">
                        <span class="blog-date">{{ $blog->created_at->format('Y.m.d') }}</span>
                        <span class="blog-staff">担当: {{ $blog->staff->name }}</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection