<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'mingguan');
        $startDate = null;
        $endDate = now();

        switch ($period) {
            case 'harian':
                $startDate = now()->startOfDay();
                break;
            case 'bulanan':
                $startDate = now()->startOfMonth();
                break;
            case 'kustom':
                $startDate = $request->start_date
                    ? Carbon::parse($request->start_date)->startOfDay()
                    : now()->startOfWeek();
                $endDate = $request->end_date
                    ? Carbon::parse($request->end_date)->endOfDay()
                    : now();
                break;
            default: // mingguan
                $startDate = now()->subDays(6)->startOfDay();
                break;
        }

        $transactions = Transaction::where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('items.product')
            ->get();

        $totalRevenue = $transactions->sum('total');
        $totalDiscount = $transactions->sum('discount');

        // Calculate total cost for profit
        $totalCost = 0;
        foreach ($transactions as $trx) {
            foreach ($trx->items as $item) {
                $cost = $item->product ? $item->product->cost : 0;
                $totalCost += $cost * $item->qty;
            }
        }

        $grossProfit = $totalRevenue - $totalCost;
        $profitMargin = $totalRevenue > 0 ? round(($grossProfit / $totalRevenue) * 100, 1) : 0;

        // Bar chart: last 7 days/periods
        $chartLabels = [];
        $chartData = [];

        if ($period === 'bulanan') {
            // Group by week
            for ($i = 3; $i >= 0; $i--) {
                $weekStart = now()->subWeeks($i)->startOfWeek();
                $weekEnd = now()->subWeeks($i)->endOfWeek();
                $chartLabels[] = 'W' . (4 - $i);
                $chartData[] = (float) Transaction::whereBetween('created_at', [$weekStart, $weekEnd])
                    ->where('status', 'completed')->sum('total');
            }
        } else {
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $dayLabels = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
                $chartLabels[] = $dayLabels[$date->dayOfWeek];
                $chartData[] = (float) Transaction::whereDate('created_at', $date->toDateString())
                    ->where('status', 'completed')->sum('total');
            }
        }

        // Top 5 products
        $topProducts = TransactionItem::selectRaw('product_name, SUM(qty) as total_qty, SUM(subtotal) as total_revenue')
            ->whereHas('transaction', fn($q) => $q->where('status', 'completed')
                ->whereBetween('created_at', [$startDate, $endDate]))
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return view('reports.index', compact(
            'period', 'totalRevenue', 'totalDiscount', 'grossProfit',
            'profitMargin', 'chartLabels', 'chartData', 'topProducts',
            'startDate', 'endDate', 'transactions'
        ));
    }
}
