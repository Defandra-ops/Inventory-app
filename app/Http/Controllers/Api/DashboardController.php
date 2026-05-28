<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function chartData()
    {
      
        $monthlyData = Transaction::select(
            DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
            DB::raw('DATE_FORMAT(created_at, "%B") as month_name'),
            DB::raw('SUM(CASE WHEN type = "credit" THEN amount ELSE 0 END) as sales')
        )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy(DB::raw('DATE_FORMAT(created_at, "%Y-%m")'))
            ->orderBy('month', 'asc')
            ->get();

   
        if ($monthlyData->isEmpty()) {
            $monthlyData = collect([
                ['month_name' => 'January', 'sales' => 0],
                ['month_name' => 'February', 'sales' => 0],
                ['month_name' => 'March', 'sales' => 0],
                ['month_name' => 'April', 'sales' => 0],
                ['month_name' => 'May', 'sales' => 0],
                ['month_name' => 'June', 'sales' => 0],
            ]);
        }

        return response()->json([
            'labels' => $monthlyData->pluck('month_name')->toArray(),
            'sales' => $monthlyData->pluck('sales')->map(fn($val) => (int)($val ?? 0))->toArray(),
        ]);
    }

    public function stats()
    {
        return response()->json([
            'totalProducts' => Product::count(),
            'totalTransactions' => Transaction::count(),
            'totalSales' => Transaction::where('type', 'credit')->sum('amount'),
            'recentTransactions' => Transaction::with('account')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }

    public function transactions()
    {
        return response()->json([
            'data' => Transaction::with('account')
                ->latest()
                ->get(),
        ]);
    }
}
