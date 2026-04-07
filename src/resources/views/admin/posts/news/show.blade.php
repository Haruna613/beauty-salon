@extends('admin.layouts.layouts')

@section('title', $news->title)

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/posts/news/show.css') }}">
@endpush

@section('content')
<div class="main-card news-detail-card">
    {{-- ボタンエリア：幅を少し絞って中央寄りに配置 --}}
    <div class="header-group">
        <a href="{{ route('admin.news.index') }}" class="btn-back">&lt; 一覧に戻る</a>
        <div class="action-buttons">
            <a href="{{ route('admin.news.edit', $news->id) }}" class="btn-edit">編集する</a>
            
            <form action="{{ route('admin.news.destroy', $news->id) }}" method="POST" onsubmit="return confirm('本当に削除しますか？');" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete">削除</button>
            </form>
        </div>
    </div>

    <article class="news-content-wrapper">
        {{-- タイトル --}}
        <div class="news-title-wrapper">
            <h1 class="news-main-title">{{ $news->title }}</h1>
        </div>
        
        {{-- サブタイトル --}}
        <p class="news-subtitle">{{ $news->subtitle }}</p>

        {{-- 画像 --}}
        @if($news->image_path)
            <div class="news-main-image">
                <img src="{{ asset($news->image_path) }}" alt="">
            </div>
        @endif

        {{-- コンテンツ --}}
        <div class="news-body">
            {!! nl2br(e($news->content)) !!}
        </div>

        {{-- 説明 --}}
        <div class="news-description-box">
            <p>{{ $news->description }}</p>
        </div>

        {{-- フッター：日付と担当者（右寄せ） --}}
        <div class="news-footer">
            <span class="news-date">{{ $news->created_at->format('Y.m.d') }}</span>
            <span class="news-staff">担当: {{ $news->staff->name }}</span>
        </div>
    </article>
</div>
@endsection
