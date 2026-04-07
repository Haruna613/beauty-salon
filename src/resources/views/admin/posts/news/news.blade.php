@extends('admin.layouts.layouts') {{-- 共通レイアウトがある前提 --}}

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/posts/news/news.css') }}">
@endpush

@section('content')
<div class="news-container">
    {{-- タイトルとボタンは枠の外（上）に配置 --}}
    <div class="header-container">
        <h1 class="main-title news-title">ニュース一覧</h1>
        <a href="{{ route('admin.news.create') }}" class="btn-create">＋ 新規投稿</a>
    </div>

    {{-- ここから薄い青色の背景枠 --}}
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

        <div class="pagination-wrapper">
            {{ $newsList->links() }}
        </div>
    </div>
</div>
@endsection
