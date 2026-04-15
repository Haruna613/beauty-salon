@extends('admin.layouts.layouts')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/store/shop-details/shop-detail.css') }}" >
@endpush

@section('content')
<div class="shop-detail-container">
    <div class="header-container">
        <h1 class="main-title shop-detail-title">店舗情報一覧</h1>
        <a href="{{ route('admin.shop-detail.edit') }}">編集</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>店舗名</th>
                    <th>電話番号</th>
                    <th>郵便番号</th>
                    <th>住所</th>
                    <th>アクセス</th>
                    <th>営業時間</th>
                    <th>休業日</th>
                    <th>スタッフ数</th>
                    <th>座席数</th>
                </tr>
            </thead>
            <tbody>
                @foreach($shopDetailList as $shopDetail)
                <tr>
                    <td>{{ $shopDetail->shop_name }}</td>
                    <td>{{ $shopDetail->phone_number }}</td>
                    <td>{{ $shopDetail->postal_code }}</td>
                    <td>{{ $shopDetail->address }}</td>
                    <td>{{ $shopDetail->access }}</td>
                    <td>{{ $shopDetail->business_hours }}</td>
                    <td>{{ $shopDetail->closed_days }}</td>
                    <td>{{ $shopDetail->staff_count }}</td>
                    <td>{{ $shopDetail->seat_count }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection