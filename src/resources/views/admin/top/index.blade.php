@extends('admin.layouts.layouts')

@section('title', '予約管理 - chouchou')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin/top/index.css') }}">
@endpush

@section('content')
<div class="calendar-container">
    <div class="calendar-header">
        <div class="date-navigation">
            <a href="{{ route('admin.top', ['date' => $prevDate]) }}" class="arrow">&lt;</a>
            <h2>{{ $date->format('Y年m月d日') }}</h2>
            <a href="{{ route('admin.top', ['date' => $nextDate]) }}" class="arrow">&gt;</a>
        </div>
        <div class="date-picker-wrapper">
            <input type="date" value="{{ $date->format('Y-m-d') }}" onchange="location.href='?date=' + this.value;">
        </div>
    </div>

    <div class="main-card">
        <div class="main-title">本日のご予約</div>
        <div class="calendar-body">

            <div class="calendar-body">
                <div class="time-column">
                    @foreach($timeSlots as $slot)
                        <div class="time-slot">{{ $slot->format('H:i') }}</div>
                    @endforeach
                </div>

                @foreach($staffs as $staff)
                <div class="staff-column">
                    <div class="staff-name">{{ $staff->name }}</div>

                    <div class="reservation-area" style="position: relative;">
                        @foreach($reservations->filter(fn($r) => $r->staff_id == $staff->id) as $reservation)
                            @php
                                $start = \Carbon\Carbon::parse($reservation->start_time);
                                $baseTime = \Carbon\Carbon::createFromTime(10, 0, 0);

                                $diffFromBase = $baseTime->diffInMinutes($start);

                                $slotHeight = 40; // 30分 = 40px
                                $topOffset = ($diffFromBase / 30) * $slotHeight;
                                $height = ($reservation->duration / 30) * $slotHeight;
                            @endphp

                            @php
                                $statusClass = '';
                                if ($reservation->status_id == 2) $statusClass = 'is-visited'; // 来店済み
                                if ($reservation->status_id == 3) $statusClass = 'is-cancelled'; // キャンセル
                            @endphp

                            <div class="reservation-block {{ $statusClass }}"
                                style="top: {{ $topOffset }}px; height: {{ $height }}px; cursor: pointer;"
                                onclick="openModal({{ json_encode([
                                    'name' => $reservation->customer->last_name . $reservation->customer->first_name,
                                    'staff_name' => $reservation->staff->name,
                                    'menus' => $reservation->menus->pluck('name')->implode('、'),
                                    'coupon' => $reservation->coupon->name ?? 'なし', // ★追加
                                    'price' => number_format($reservation->total_price) . '円', // ★追加
                                    'memo' => $reservation->memo ?? 'なし', // ★追加
                                    'admin_memo' => $reservation->admin_memo ?? 'なし', // ★追加
                                    'date' => $reservation->reservation_date,
                                    'start' => $reservation->start_time,
                                    'end' => $reservation->end_time,
                                    'duration' => $reservation->duration,
                                    // 修正後
                                    'last_date' => $reservation->customer->pastReservations->reservation_date ?? '前回来店なし',
                                    'last_menu' => $reservation->customer->pastReservations
                                                ? $reservation->customer->pastReservations->menus->pluck('name')->implode('、')
                                                : 'なし',
                                    'status_name' => $reservation->status->name, // ②現在のステータス名を追加
                                    'status_id' => $reservation->status_id,
                                    'id' => $reservation->id
                                ]) }})">
                                <p class="reservation-name">{{ $reservation->customer->last_name }}{{ $reservation->customer->first_name }}様</p>
                                <p class="reservation-time">{{ $reservation->start_time }}-{{ $reservation->end_time }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div id="reservationModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h3 id="m-name" class="modal-title"></h3>
            <div class="modal-grid">
                <p><strong>担当:</strong> <span id="m-staff"></span></p>
                <p><strong>現在の状態:</strong> <span id="m-status" class="status-badge"></span></p>
                <p><strong>予約日:</strong> <span id="m-date"></span></p>
                <p><strong>時間:</strong> <span id="m-start"></span> 〜 <span id="m-end"></span> (<span id="m-duration"></span>分)</p>
                <p><strong>メニュー:</strong> <span id="m-menus"></span></p>
                <p><strong>クーポン:</strong> <span id="m-coupon"></span></p> <!-- ★追加 -->
                <p style="border-bottom: 1px solid #327782; padding-bottom: 15px;"><strong>合計金額:</strong> <span id="m-price"></span></p> <!-- ★追加 -->
                <p><strong>お客様備考:</strong> <span id="m-memo" class="memo-text"></span></p> <!-- ★追加 -->
                <p style="border-bottom: 1px solid #327782; padding-bottom: 15px;"><strong>スタッフメモ:</strong> <span id="m-admin-memo" class="memo-text"></span></p> <!-- ★追加 -->
                <p><strong>前回のご来店:</strong> <span id="m-last-date"></span></p>
                <p><strong>前回のメニュー:</strong> <span id="m-last-menu"></span></p>
            </div>
            <div id="modal-footer-buttons" class="modal-buttons">
                <form id="form-visited" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-visited">来店済み</button>
                </form>
                <form id="form-cancel" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-cancel">キャンセル</button>
                </form>
            </div>
            <p id="m-status-fixed" style="display:none; text-align:center; color: #888; margin-top: 20px;">
                ※この予約は完了またはキャンセル済みのため変更できません。
            </p>
        </div>
    </div>
</div>
@endsection

    @push('scripts')
    <script>
        // 予約詳細モーダルの制御（このページ専用）
        function openModal(data) {
            document.getElementById('m-name').innerText = data.name + ' 様';
            document.getElementById('m-staff').innerText = data.staff_name;
            document.getElementById('m-status').innerText = data.status_name;
            document.getElementById('m-date').innerText = data.date;
            document.getElementById('m-start').innerText = data.start;
            document.getElementById('m-end').innerText = data.end;
            document.getElementById('m-duration').innerText = data.duration;
            document.getElementById('m-menus').innerText = data.menus;
            document.getElementById('m-coupon').innerText = data.coupon;
            document.getElementById('m-price').innerText = data.price;
            document.getElementById('m-memo').innerText = data.memo;
            document.getElementById('m-admin-memo').innerText = data.admin_memo;
            document.getElementById('m-last-date').innerText = data.last_date;
            document.getElementById('m-last-menu').innerText = data.last_menu;

            const buttonArea = document.getElementById('modal-footer-buttons');
            const fixedMessage = document.getElementById('m-status-fixed');

            if (data.status_id == 1) {
                buttonArea.style.display = "flex";
                fixedMessage.style.display = "none";
            } else {
                buttonArea.style.display = "none";
                fixedMessage.style.display = "block";
            }

            document.getElementById('form-visited').action = `/admin/reservations/${data.id}/status/2`;
            document.getElementById('form-cancel').action = `/admin/reservations/${data.id}/status/3`;

            document.getElementById('reservationModal').style.display = "block";
        }

        function closeModal() {
            document.getElementById('reservationModal').style.display = "none";
        }

        window.onclick = function(event) {
            let modal = document.getElementById('reservationModal');
            if (event.target == modal) closeModal();
        }
    </script>
    @endpush
</body>
</html>
