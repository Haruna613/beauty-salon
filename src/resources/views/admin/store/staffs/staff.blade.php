@extends('admin.layouts.layouts')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/store/staffs/staff.css') }}" >
@endpush

@section('content')
<div class="staff-container">
    <div class="header-container">
        <h1 class="main-title staff-title">スタッフ一覧</h1>
        <a href="{{ route('admin.staff.create') }}" class="btn-create">＋ 追加</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>名前</th>
                    <th>メールアドレス</th>
                    <th>役職</th>
                    <th>画像</th>
                    <th>メッセージ</th>
                    <th>指名料</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                @foreach($staffList as $staff)
                <tr>
                    <td>{{ $staff->name }}</td>
                    <td>{{ $staff->email }}</td>
                    <td>{{ $staff->role }}</td>
                    <td>
                        @if($staff->image_path)
                            <img src="{{ asset($staff->image_path) }}" alt="{{ $staff->name }}" style="width: 100px; height: 100px; object-fit: cover;">
                        @else
                            <span>No Image</span>
                        @endif
                    </td>
                    <td>{{ $staff->message }}</td>
                    <td>{{ number_format($staff->nomination_fee) }}円</td>

                    <td class="action-cell">
                        <a href="{{ route('admin.staff.edit', $staff->id) }}" class="btn-edit">編集</a>
                        <form action="{{ route('admin.staff.destroy', $staff->id) }}" method="POST" onsubmit="return confirm('本当に削除しますか？');">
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