@extends('admin.layouts.layouts')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/store/coupons/coupon.css') }}" >
@endpush

@section('content')
<div class="coupon-container">
    <div class="header-container">
        <h1 class="main-title coupon-title">クーポン一覧</h1>
        <a href="{{ route('admin.coupon.create') }}" class="btn-create">＋ 追加</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>名前</th>
                    <th>割引額</th>
                    <th>対象タイプ</th>
                    <th>対象者</th>
                    <th>対象メニュー</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                @foreach($couponList as $coupon)
                <tr>
                    <td>{{ $coupon->name }}</td>
                    <td>{{ number_format($coupon->discount_amount) }}円</td>
                    <td>
                        @if($coupon->scope_type == 'all')
                            全てのメニュー
                        @elseif($coupon->scope_type == 'set_only')
                            セットメニューのみ
                        @elseif($coupon->scope_type == 'single_only')
                            単品メニューのみ
                        @else
                            特定のメニュー限定
                        @endif
                    </td>
                    <td>
                        @if($coupon->target_type == 'first')
                            初来店の方
                        @elseif($coupon->target_type == 'repeat')
                            再来店の方
                        @else
                            全ての方
                        @endif
                    </td>
                    <td>{{ $coupon->menu->name ?? ''}}</td>
                    <td class="action-cell">
                        <a href="{{ route('admin.coupon.edit', $coupon->id) }}" class="btn-edit">編集</a>
                        <form action="{{ route('admin.coupon.destroy', $coupon->id) }}" method="POST" style="display:inline;">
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