<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use Carbon\Carbon;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::with([
            'latestReservation.staff', // 未来または直近の予約
            'latestReservation.menus',
            'pastReservations.menus'   // 過去の予約
        ]);

        // 検索処理
        if ($request->filled('name')) {
            $query->where(function($q) use ($request) {
                $q->where('last_name', 'like', "%{$request->name}%")
                ->orWhere('first_name', 'like', "%{$request->name}%");
            });
        }
        if ($request->filled('phone')) {
            $query->where('phone', 'like', "%{$request->phone}%");
        }
        // 最新予約日検索
        if ($request->filled('latest_date')) {
            $query->whereHas('latestReservation', function($q) use ($request) {
                $q->where('reservation_date', $request->latest_date);
            });
        }

        // 前回来店日検索
        if ($request->filled('past_date')) {
            $query->whereHas('reservations', function($q) use ($request) {
                $q->where('reservation_date', $request->past_date)
                ->where('status_id', 2); // 必ず「来店済み」のデータを探す
            });
        }

        // 担当スタッフ検索
        if ($request->filled('staff_id')) {
            $query->whereHas('latestReservation', function($q) use ($request) {
                $q->where('staff_id', $request->staff_id);
            });
        }

        // 未受診フラグ（3ヶ月以上来店なし）
        if ($request->has('inactive')) {
            $threeMonthsAgo = now()->subMonths(3)->format('Y-m-d');
            // 「最終来店日が3ヶ月前より古い」または「一度も来店（予約）がない」顧客
            $query->whereDoesntHave('latestReservation', function($q) use ($threeMonthsAgo) {
                $q->where('reservation_date', '>=', $threeMonthsAgo);
            });
        }

        $customers = $query->paginate(3); // 1ページ3件
        $staffs = \App\Models\Staff::where('role', 'スタイリスト')->get();

        return view('admin.customers.customer', compact('customers', 'staffs'));
    }
}
