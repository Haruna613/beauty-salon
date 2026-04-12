@extends('admin.layouts.layouts')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/posts/hair-styles/hair-style.css') }}">
@endpush

@section('content')
<div class="hair-style-container">
    <div class="header-container">
        <h1 class="main-title hair-style-title">ヘアスタイル一覧</h1>
        <a href="{{ route('admin.hair-style.create') }}" class="btn-create">＋ 新規投稿</a>
    </div>

    <div class="table-controls">
        <div class="pagination-simple">
            @if ($hairStyleList->lastPage() > 1)
                @if ($hairStyleList->onFirstPage())
                    <span class="disabled">&laquo;</span>
                @else
                    <a href="{{ $hairStyleList->previousPageUrl() }}">&laquo;</a>
                @endif

                @for ($i = 1; $i <= $hairStyleList->lastPage(); $i++)
                    <a href="{{ $hairStyleList->url($i) }}" class="{{ ($hairStyleList->currentPage() == $i) ? 'active' : '' }}">
                        {{ $i }}
                    </a>
                @endfor

                @if ($hairStyleList->hasMorePages())
                    <a href="{{ $hairStyleList->nextPageUrl() }}">&raquo;</a>
                @else
                    <span class="disabled">&raquo;</span>
                @endif
            @endif
        </div>
    </div>

    <div class="main-card hair-style-list-card">
        <div class="hair-style-grid">
            @foreach($hairStyleList as $hairStyle)
            <a href="{{ route('admin.hair-style.show', $hairStyle->id) }}" class="hair-style-item-card">
                <div class="hair-style-image">
                    @if($hairStyle->image_path)
                        <img src="{{ asset($hairStyle->image_path) }}" alt="">
                    @else
                        <div class="no-image">No Image</div>
                    @endif
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection