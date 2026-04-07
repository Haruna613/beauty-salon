@extends('admin.layouts.layouts')

@section('title', '顧客管理 - chouchou')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/customers/customer.css') }}">
@endpush

@section('content')
    <div class="main-card">
        <h1 class="main-title customer-title">顧客一覧</h1>

        <!-- 検索フォーム -->
        <form action="{{ route('admin.customers.customer') }}" method="GET" class="search-form">
            <div class="search-group">
                <div class="search-item">
                    <label>名前・カナ</label>
                    <input type="text" name="name" placeholder="例：斉藤" value="{{ request('name') }}">
                </div>
                <div class="search-item">
                    <label>電話番号</label>
                    <input type="text" name="phone" placeholder="例：090" value="{{ request('phone') }}">
                </div>
                <div class="search-item">
                    <label>担当スタッフ</label>
                    <select name="staff_id">
                        <option value="">すべて</option>
                        @foreach($staffs as $staff)
                            <option value="{{ $staff->id }}" {{ request('staff_id') == $staff->id ? 'selected' : '' }}>{{ $staff->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="search-group mt-15">
                <div class="search-item">
                    <label>最新予約日</label>
                    <input type="date" name="latest_date" value="{{ request('latest_date') }}">
                </div>
                <div class="search-item">
                    <label>前回来店日</label>
                    <input type="date" name="past_date" value="{{ request('past_date') }}">
                </div>
                <div class="search-item checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="inactive" value="1" {{ request('inactive') ? 'checked' : '' }}> 3ヶ月以上未受診
                    </label>
                </div>
                <div class="search-item btn-group">
                    <button type="submit" class="btn-search">検索する</button>
                </div>
            </div>
        </form>

        <!-- ページネーション（上部） -->
        <div class="table-controls">
            <div class="pagination-simple">
                @if ($customers->lastPage() > 1)
                    @if ($customers->onFirstPage())
                        <span class="disabled">&laquo;</span>
                    @else
                        <a href="{{ $customers->previousPageUrl() }}">&laquo;</a>
                    @endif

                    @for ($i = 1; $i <= $customers->lastPage(); $i++)
                        <a href="{{ $customers->url($i) }}" class="{{ ($customers->currentPage() == $i) ? 'active' : '' }}">
                            {{ $i }}
                        </a>
                    @endfor

                    @if ($customers->hasMorePages())
                        <a href="{{ $customers->nextPageUrl() }}">&raquo;</a>
                    @else
                        <span class="disabled">&raquo;</span>
                    @endif
                @endif
            </div>
        </div>

        <!-- テーブル -->
        <div class="table-wrapper">
            <table class="customer-table">
                <thead>
                    <tr>
                        <th>基本情報</th>
                        <th>連絡先・住所</th>
                        <th>最新予約</th>
                        <th>前回来店</th>
                        <th>備考</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $customer)
                    <tr>
                        <td>
                            <span class="name-kanji">{{ $customer->last_name }} {{ $customer->first_name }}</span><br>
                            <span class="name-kana">{{ $customer->last_kana }} {{ $customer->first_kana }}</span><br>
                            <span class="sub-text">{{ $customer->gender->name ?? '' }} / {{ $customer->birthday }}</span>
                        </td>
                        <td>
                            <span class="sub-text">📞 {{ $customer->phone }}</span><br>
                            <span class="sub-text">✉️ {{ $customer->email }}</span><br>
                            <span class="sub-text block">〒{{ $customer->postcode }}</span><br>
                            <span class="sub-text block address-text">{{ $customer->address }}</span>
                        </td>
                        <td>
                            @if($customer->latestReservation)
                                {{ $customer->latestReservation->reservation_date }}<br>
                                <span class="sub-text">担当: {{ $customer->latestReservation->staff->name }}</span><br>
                                <span class="sub-text">メニュー: {{ $customer->latestReservation->menus->pluck('name')->implode(',') }}</span>
                            @else - @endif
                        </td>
                        <td>
                            @if($customer->pastReservations)
                                {{ $customer->pastReservations->reservation_date }}<br>
                                <span class="sub-text">{{ $customer->pastReservations->menus->pluck('name')->implode(',') }}</span>
                            @else - @endif
                        </td>
                        <td class="memo-cell">{{ $customer->memo ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
</body>
</html>