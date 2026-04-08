<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        // Today's sales
        $todaySales = Transaction::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->sum('total');

        $yesterdaySales = Transaction::whereDate('created_at', $yesterday)
            ->where('status', 'completed')
            ->sum('total');

        $salesChange = $yesterdaySales > 0
            ? round((($todaySales - $yesterdaySales) / $yesterdaySales) * 100, 1)
            : 0;

        // Today's transaction count
        $todayCount = Transaction::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->count();

        $yesterdayCount = Transaction::whereDate('created_at', $yesterday)
            ->where('status', 'completed')
            ->count();

        $countChange = $yesterdayCount > 0
            ? round((($todayCount - $yesterdayCount) / $yesterdayCount) * 100, 1)
            : 0;

        // 7-day weekly trend
        $weeklyData = [];
        $weeklyLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dayLabels = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
            $weeklyLabels[] = $dayLabels[$date->dayOfWeek];
            $weeklyData[] = (float) Transaction::whereDate('created_at', $date->toDateString())
                ->where('status', 'completed')
                ->sum('total');
        }

        // Last cashier log
        $lastTransaction = Transaction::with('user')->latest()->first();

        $storeName = Setting::get('store_name', 'Cabang Pusat - Jakarta');

        return view('dashboard', compact(
            'todaySales', 'yesterdaySales', 'salesChange',
            'todayCount', 'yesterdayCount', 'countChange',
            'weeklyData', 'weeklyLabels',
            'lastTransaction', 'storeName'
        ));
    }
}
