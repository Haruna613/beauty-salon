@extends('admin.layouts.layouts')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/store/items/item.css') }}" >
@endpush

@section('content')
<div class="item-container">
    <div class="header-container">
        <h1 class="main-title item-title">商品一覧</h1>
        <a href="{{ route('admin.item.create') }}" class="btn-create">＋ 追加</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>名前</th>
                    <th>金額</th>
                    <th>説明</th>
                    <th>画像</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                @foreach($itemList as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ number_format($item->price) }}円</td>
                    <td>{{ $item->description }}</td>
                    <td>
                        @if($item->image_path)
                            <img src="{{ asset($item->image_path) }}" alt="{{ $item->name }}" style="width: 100px; height: 100px; object-fit: cover;">
                        @else
                            <span>No Image</span>
                        @endif
                    </td>

                    <td class="action-cell">
                        <a href="{{ route('admin.item.edit', $item->id) }}" class="btn-edit">編集</a>
                        <form action="{{ route('admin.item.destroy', $item->id) }}" method="POST" onsubmit="return confirm('本当に削除しますか？');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">削除</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection