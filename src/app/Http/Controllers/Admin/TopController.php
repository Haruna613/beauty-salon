<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Staff;
use Carbon\Carbon;

class TopController extends Controller
{
    public function index(Request $request)
    {
        // 日付を取得（指定がなければ今日）
        $date = $request->query('date')
            ? Carbon::parse($request->query('date'))
            : Carbon::today();

        // 前日・翌日
        $prevDate = $date->copy()->subDay()->format('Y-m-d');
        $nextDate = $date->copy()->addDay()->format('Y-m-d');

        // スタイリストのみ取得
        $staffs = Staff::where('role', 'スタイリスト')->get();

        // 当日の予約取得（スタッフごとに eager load）
        $reservations = Reservation::with([
            // 顧客に紐づく「過去の来店済み予約」だけを1件取得
            'customer.reservations' => function($query) use ($date) {
                $query->where('reservation_date', '<', $date->format('Y-m-d'))
                    ->where('status_id', 2) // 「来店済み」のID
                    ->orderBy('reservation_date', 'desc')
                    ->limit(1); // 1件だけでOK
            },
            // その「過去の予約」に紐づくメニューも取得
            'customer.reservations.menus',
            'menus',
            'coupon',
            'staff',
            'status'
        ])
        ->where('reservation_date', $date->format('Y-m-d'))
        ->get();

        // ①修正：10:00〜19:00の30分刻み
        $timeSlots = [];
        $startTime = Carbon::createFromTime(10, 0, 0);
        $endTime = Carbon::createFromTime(19, 0, 0);
        while ($startTime <= $endTime) {
            $timeSlots[] = $startTime->copy();
            $startTime->addMinutes(30);
        }
        return view('admin.top.index', compact('date','prevDate','nextDate','staffs','reservations','timeSlots'));
    }
}
