@extends('admin.layouts.layouts')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/store/menus/menu.css') }}" >
@endpush

@section('content')
<div class="menu-container">
    <div class="header-container">
        <h1 class="main-title menu-title">メニュー一覧</h1>
        <a href="{{ route('admin.menu.create') }}" class="btn-create">＋ 追加</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>名前</th>
                    <th>金額</th>
                    <th>所要時間</th>
                    <th>説明</th>
                    <th>タイプ</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                @foreach($menuList as $menu)
                <tr>
                    <td>{{ $menu->name }}</td>
                    <td>{{ number_format($menu->price) }}円</td>
                    <td>{{ $menu->duration }}分</td>
                    <td>{{ $menu->description }}</td>
                    <td>
                        @if($menu->is_set == 0)
                            単品
                        @else
                            セット
                        @endif
                    </td>
                    <td class="action-cell">
                        <a href="{{ route('admin.menu.edit', $menu->id) }}" class="btn-edit">編集</a>
                        <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('本当に削除しますか？');">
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