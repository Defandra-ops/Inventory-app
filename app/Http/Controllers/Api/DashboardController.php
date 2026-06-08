<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\Account;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $products = Product::all();
        $accounts = Account::all();

        return response()->json([
            'products' => $products,
            'accounts' => $accounts,
            'chartData' => $this->buildChartData(),
        ]);
    }

    private function buildChartData(): array
    {
        $monthlyData = Transaction::select(
            DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
            DB::raw('DATE_FORMAT(created_at, "%B") as month_name'),
            DB::raw('SUM(CASE WHEN type = "credit" THEN amount ELSE 0 END) as sales')
        )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy(DB::raw('DATE_FORMAT(created_at, "%Y-%m")'), DB::raw('DATE_FORMAT(created_at, "%B")'))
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

        return [
            'labels' => $monthlyData->pluck('month_name')->toArray(),
            'sales' => $monthlyData->pluck('sales')->map(fn($val) => (int)($val ?? 0))->toArray(),
        ];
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
