@extends('admin.layouts.layouts')

@section('title', $hairStyle->title)

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/posts/hair-styles/show.css') }}">
@endpush

@section('content')
<div class="main-card hair-style-detail-card">
    <div class="header-group">
        <a href="{{ route('admin.hair-style.index') }}" class="btn-back">&lt; 一覧に戻る</a>
        <div class="action-buttons">
            <a href="{{ route('admin.hair-style.edit', $hairStyle->id) }}" class="btn-edit">編集する</a>

            <form action="{{ route('admin.hair-style.destroy', $hairStyle->id) }}" method="POST" onsubmit="return confirm('本当に削除しますか？');" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete">削除</button>
            </form>
        </div>
    </div>

    <div class="hair-style-content-wrapper">
        <p class="hair-style-tag">{{ $hairStyle->tag }}</p>

        @if($hairStyle->image_path)
            <div class="hair-style-main-image">
                <img src="{{ asset($hairStyle->image_path) }}" alt="">
            </div>
        @endif

        <div class="hair-style-body">
            {!! nl2br(e($hairStyle->description)) !!}
        </div>

        <div class="hair-style-footer">
            <span class="hair-style-date">{{ $hairStyle->created_at->format('Y.m.d') }}</span>
            <span class="hair-style-staff">担当: {{ $hairStyle->staff->name }}</span>
        </div>
    </div>
</div>
@endsection
