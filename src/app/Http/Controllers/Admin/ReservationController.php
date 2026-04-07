<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function updateStatus($id, $status_id)
    {
        $reservation = Reservation::findOrFail($id);

        // ステータスを更新（2:来店済み, 3:キャンセル など）
        $reservation->status_id = $status_id;
        $reservation->save();

        // 元のページ（スケジュール画面）に戻る
        return redirect()->back()->with('success', 'ステータスを更新しました');
    }
}
