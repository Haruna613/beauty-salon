@extends('admin.layouts.layouts')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/posts/news/news.css') }}">
@endpush

@section('content')
<div class="news-container">
    <div class="header-container">
        <h1 class="main-title news-title">ニュース一覧</h1>
        <a href="{{ route('admin.news.create') }}" class="btn-create">＋ 新規投稿</a>
    </div>

    <div class="table-controls">
        <div class="pagination-simple">
            @if ($newsList->lastPage() > 1)
                @if ($newsList->onFirstPage())
                    <span class="disabled">&laquo;</span>
                @else
                    <a href="{{ $newsList->previousPageUrl() }}">&laquo;</a>
                @endif

                @for ($i = 1; $i <= $newsList->lastPage(); $i++)
                    <a href="{{ $newsList->url($i) }}" class="{{ ($newsList->currentPage() == $i) ? 'active' : '' }}">
                        {{ $i }}
                    </a>
                @endfor

                @if ($newsList->hasMorePages())
                    <a href="{{ $newsList->nextPageUrl() }}">&raquo;</a>
                @else
                    <span class="disabled">&raquo;</span>
                @endif
            @endif
        </div>
    </div>

    <div class="main-card news-list-card">
        <div class="news-grid">
            @foreach($newsList as $news)
            <a href="{{ route('admin.news.show', $news->id) }}" class="news-item-card">
                <div class="news-image">
                    @if($news->image_path)
                        <img src="{{ asset($news->image_path) }}" alt="">
                    @else
                        <div class="no-image">No Image</div>
                    @endif
                </div>
                <div class="news-content">
                    <h2 class="news-item-title">{{ $news->title }}</h2>
                    <p class="news-subtitle">{{ $news->subtitle }}</p>
                    <p class="news-description">{{ Str::limit($news->description, 50) }}</p>
                    <div class="news-footer">
                        <span class="news-date">{{ $news->created_at->format('Y.m.d') }}</span>
                        <span class="news-staff">担当: {{ $news->staff->name }}</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
