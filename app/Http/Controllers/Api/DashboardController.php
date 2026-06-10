<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\Account;
use App\Models\Inventory;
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

    public function reports()
    {
        return response()->json([
            'daily' => $this->getDailyReport(),
            'weekly' => $this->getWeeklyReport(),
            'monthly' => $this->getMonthlyReport(),
        ]);
    }

    public function exportReports()
    {
        $reports = [
            'daily' => $this->getDailyReport(),
            'weekly' => $this->getWeeklyReport(),
            'monthly' => $this->getMonthlyReport(),
        ];

        $filename = 'inventory_reports_'.now()->format('Ymd').'.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($reports) {
            $out = fopen('php://output', 'w');

         
            fputcsv($out, ['Period', 'Metric', 'Value']);
            fputcsv($out, ['Today', 'Added', $reports['daily']['today']['added']]);
            fputcsv($out, ['Today', 'Removed', $reports['daily']['today']['removed']]);
            fputcsv($out, ['Today', 'Net', $reports['daily']['today']['net']]);
            fputcsv($out, ['Today', 'TotalProducts', $reports['daily']['today']['totalProducts']]);
            fputcsv($out, ['Today', 'TotalStock', $reports['daily']['today']['totalStock']]);
            fputcsv($out, []);

         
            fputcsv($out, ['Itemized Today - Added', 'Product ID', 'Name', 'SKU', 'Qty']);
            foreach ($reports['daily']['today']['itemsAdded'] as $it) {
                fputcsv($out, ['', $it['product_id'], $it['name'], $it['sku'], $it['qty']]);
            }
            fputcsv($out, []);

            
            fputcsv($out, ['Itemized Today - Removed', 'Product ID', 'Name', 'SKU', 'Qty']);
            foreach ($reports['daily']['today']['itemsRemoved'] as $it) {
                fputcsv($out, ['', $it['product_id'], $it['name'], $it['sku'], $it['qty']]);
            }
            fputcsv($out, []);

           
            fputcsv($out, ['Period', 'Metric', 'Value']);
            fputcsv($out, ['ThisWeek', 'Added', $reports['weekly']['thisWeek']['added']]);
            fputcsv($out, ['ThisWeek', 'Removed', $reports['weekly']['thisWeek']['removed']]);
            fputcsv($out, ['ThisWeek', 'Net', $reports['weekly']['thisWeek']['net']]);
            fputcsv($out, ['ThisWeek', 'TotalProducts', $reports['weekly']['thisWeek']['totalProducts']]);
            fputcsv($out, ['ThisWeek', 'TotalStock', $reports['weekly']['thisWeek']['totalStock']]);
            fputcsv($out, []);

       
            fputcsv($out, ['Itemized ThisWeek - Added', 'Product ID', 'Name', 'SKU', 'Qty']);
            foreach ($reports['weekly']['thisWeek']['itemsAdded'] as $it) {
                fputcsv($out, ['', $it['product_id'], $it['name'], $it['sku'], $it['qty']]);
            }
            fputcsv($out, []);

    
            fputcsv($out, ['Itemized ThisWeek - Removed', 'Product ID', 'Name', 'SKU', 'Qty']);
            foreach ($reports['weekly']['thisWeek']['itemsRemoved'] as $it) {
                fputcsv($out, ['', $it['product_id'], $it['name'], $it['sku'], $it['qty']]);
            }
            fputcsv($out, []);

   
            fputcsv($out, ['Period', 'Metric', 'Value']);
            fputcsv($out, ['ThisMonth', 'Added', $reports['monthly']['thisMonth']['added']]);
            fputcsv($out, ['ThisMonth', 'Removed', $reports['monthly']['thisMonth']['removed']]);
            fputcsv($out, ['ThisMonth', 'Net', $reports['monthly']['thisMonth']['net']]);
            fputcsv($out, ['ThisMonth', 'TotalProducts', $reports['monthly']['thisMonth']['totalProducts']]);
            fputcsv($out, ['ThisMonth', 'TotalStock', $reports['monthly']['thisMonth']['totalStock']]);
            fputcsv($out, []);

     
            fputcsv($out, ['Itemized ThisMonth - Added', 'Product ID', 'Name', 'SKU', 'Qty']);
            foreach ($reports['monthly']['thisMonth']['itemsAdded'] as $it) {
                fputcsv($out, ['', $it['product_id'], $it['name'], $it['sku'], $it['qty']]);
            }
            fputcsv($out, []);

          
            fputcsv($out, ['Itemized ThisMonth - Removed', 'Product ID', 'Name', 'SKU', 'Qty']);
            foreach ($reports['monthly']['thisMonth']['itemsRemoved'] as $it) {
                fputcsv($out, ['', $it['product_id'], $it['name'], $it['sku'], $it['qty']]);
            }
            fputcsv($out, []);
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function getDailyReport(): array
    {
        $today = now()->startOfDay();
        $yesterday = now()->subDay()->startOfDay();

        $todayAdded = Inventory::where('change', '>', 0)
            ->where('created_at', '>=', $today)
            ->sum('change');

        $todayRemoved = abs(Inventory::where('change', '<', 0)
            ->where('created_at', '>=', $today)
            ->sum('change'));

        $yesterdayAdded = Inventory::where('change', '>', 0)
            ->whereBetween('created_at', [$yesterday, $today])
            ->sum('change');

        $yesterdayRemoved = abs(Inventory::where('change', '<', 0)
            ->whereBetween('created_at', [$yesterday, $today])
            ->sum('change'));

     
        $todayAddedItems = Inventory::select('inventories.product_id', DB::raw('SUM(inventories.change) as qty'), 'products.name', 'products.sku')
            ->join('products', 'products.id', '=', 'inventories.product_id')
            ->where('inventories.change', '>', 0)
            ->where('inventories.created_at', '>=', $today)
            ->groupBy('inventories.product_id', 'products.name', 'products.sku')
            ->get()
            ->map(fn($i) => [
                'product_id' => $i->product_id,
                'name' => $i->name,
                'sku' => $i->sku,
                'qty' => (int) $i->qty,
            ])->toArray();

        $todayRemovedItems = Inventory::select('inventories.product_id', DB::raw('SUM(inventories.change) as qty'), 'products.name', 'products.sku')
            ->join('products', 'products.id', '=', 'inventories.product_id')
            ->where('inventories.change', '<', 0)
            ->where('inventories.created_at', '>=', $today)
            ->groupBy('inventories.product_id', 'products.name', 'products.sku')
            ->get()
            ->map(fn($i) => [
                'product_id' => $i->product_id,
                'name' => $i->name,
                'sku' => $i->sku,
                'qty' => abs((int) $i->qty),
            ])->toArray();

        $yesterdayAddedItems = Inventory::select('inventories.product_id', DB::raw('SUM(inventories.change) as qty'), 'products.name', 'products.sku')
            ->join('products', 'products.id', '=', 'inventories.product_id')
            ->where('inventories.change', '>', 0)
            ->whereBetween('inventories.created_at', [$yesterday, $today])
            ->groupBy('inventories.product_id', 'products.name', 'products.sku')
            ->get()
            ->map(fn($i) => [
                'product_id' => $i->product_id,
                'name' => $i->name,
                'sku' => $i->sku,
                'qty' => (int) $i->qty,
            ])->toArray();

        $yesterdayRemovedItems = Inventory::select('inventories.product_id', DB::raw('SUM(inventories.change) as qty'), 'products.name', 'products.sku')
            ->join('products', 'products.id', '=', 'inventories.product_id')
            ->where('inventories.change', '<', 0)
            ->whereBetween('inventories.created_at', [$yesterday, $today])
            ->groupBy('inventories.product_id', 'products.name', 'products.sku')
            ->get()
            ->map(fn($i) => [
                'product_id' => $i->product_id,
                'name' => $i->name,
                'sku' => $i->sku,
                'qty' => abs((int) $i->qty),
            ])->toArray();

        $addedComparison = $yesterdayAdded > 0 ? round((($todayAdded - $yesterdayAdded) / $yesterdayAdded) * 100, 2) : 0;
        $removedComparison = $yesterdayRemoved > 0 ? round((($todayRemoved - $yesterdayRemoved) / $yesterdayRemoved) * 100, 2) : 0;

        return [
            'today' => [
                'added' => (int)$todayAdded,
                'removed' => (int)$todayRemoved,
                'net' => (int)($todayAdded - $todayRemoved),
                'totalProducts' => Product::count(),
                'totalStock' => (int) Product::sum('quantity'),
                'itemsAdded' => $todayAddedItems,
                'itemsRemoved' => $todayRemovedItems,
            ],
            'yesterday' => [
                'added' => (int)$yesterdayAdded,
                'removed' => (int)$yesterdayRemoved,
                'net' => (int)($yesterdayAdded - $yesterdayRemoved),
                'itemsAdded' => $yesterdayAddedItems,
                'itemsRemoved' => $yesterdayRemovedItems,
            ],
            'comparison' => [
                'addedChange' => $addedComparison,
                'removedChange' => $removedComparison,
            ],
        ];
    }

    private function getWeeklyReport(): array
    {
        $thisWeekStart = now()->startOfWeek();
        $lastWeekStart = now()->subWeek()->startOfWeek();
        $lastWeekEnd = now()->subWeek()->endOfWeek();

        $thisWeekAdded = Inventory::where('change', '>', 0)
            ->where('created_at', '>=', $thisWeekStart)
            ->sum('change');

        $thisWeekRemoved = abs(Inventory::where('change', '<', 0)
            ->where('created_at', '>=', $thisWeekStart)
            ->sum('change'));

        $lastWeekAdded = Inventory::where('change', '>', 0)
            ->whereBetween('created_at', [$lastWeekStart, $lastWeekEnd])
            ->sum('change');

        $lastWeekRemoved = abs(Inventory::where('change', '<', 0)
            ->whereBetween('created_at', [$lastWeekStart, $lastWeekEnd])
            ->sum('change'));

    
        $thisWeekAddedItems = Inventory::select('inventories.product_id', DB::raw('SUM(inventories.change) as qty'), 'products.name', 'products.sku')
            ->join('products', 'products.id', '=', 'inventories.product_id')
            ->where('inventories.change', '>', 0)
            ->where('inventories.created_at', '>=', $thisWeekStart)
            ->groupBy('inventories.product_id', 'products.name', 'products.sku')
            ->get()
            ->map(fn($i) => [
                'product_id' => $i->product_id,
                'name' => $i->name,
                'sku' => $i->sku,
                'qty' => (int) $i->qty,
            ])->toArray();

        $thisWeekRemovedItems = Inventory::select('inventories.product_id', DB::raw('SUM(inventories.change) as qty'), 'products.name', 'products.sku')
            ->join('products', 'products.id', '=', 'inventories.product_id')
            ->where('inventories.change', '<', 0)
            ->where('inventories.created_at', '>=', $thisWeekStart)
            ->groupBy('inventories.product_id', 'products.name', 'products.sku')
            ->get()
            ->map(fn($i) => [
                'product_id' => $i->product_id,
                'name' => $i->name,
                'sku' => $i->sku,
                'qty' => abs((int) $i->qty),
            ])->toArray();

        $lastWeekAddedItems = Inventory::select('inventories.product_id', DB::raw('SUM(inventories.change) as qty'), 'products.name', 'products.sku')
            ->join('products', 'products.id', '=', 'inventories.product_id')
            ->where('inventories.change', '>', 0)
            ->whereBetween('inventories.created_at', [$lastWeekStart, $lastWeekEnd])
            ->groupBy('inventories.product_id', 'products.name', 'products.sku')
            ->get()
            ->map(fn($i) => [
                'product_id' => $i->product_id,
                'name' => $i->name,
                'sku' => $i->sku,
                'qty' => (int) $i->qty,
            ])->toArray();

        $lastWeekRemovedItems = Inventory::select('inventories.product_id', DB::raw('SUM(inventories.change) as qty'), 'products.name', 'products.sku')
            ->join('products', 'products.id', '=', 'inventories.product_id')
            ->where('inventories.change', '<', 0)
            ->whereBetween('inventories.created_at', [$lastWeekStart, $lastWeekEnd])
            ->groupBy('inventories.product_id', 'products.name', 'products.sku')
            ->get()
            ->map(fn($i) => [
                'product_id' => $i->product_id,
                'name' => $i->name,
                'sku' => $i->sku,
                'qty' => abs((int) $i->qty),
            ])->toArray();

        $addedComparison = $lastWeekAdded > 0 ? round((($thisWeekAdded - $lastWeekAdded) / $lastWeekAdded) * 100, 2) : 0;
        $removedComparison = $lastWeekRemoved > 0 ? round((($thisWeekRemoved - $lastWeekRemoved) / $lastWeekRemoved) * 100, 2) : 0;

        return [
            'thisWeek' => [
                'added' => (int)$thisWeekAdded,
                'removed' => (int)$thisWeekRemoved,
                'net' => (int)($thisWeekAdded - $thisWeekRemoved),
                'totalProducts' => Product::count(),
                'totalStock' => (int) Product::sum('quantity'),
                'itemsAdded' => $thisWeekAddedItems,
                'itemsRemoved' => $thisWeekRemovedItems,
            ],
            'lastWeek' => [
                'added' => (int)$lastWeekAdded,
                'removed' => (int)$lastWeekRemoved,
                'net' => (int)($lastWeekAdded - $lastWeekRemoved),
                'itemsAdded' => $lastWeekAddedItems,
                'itemsRemoved' => $lastWeekRemovedItems,
            ],
            'comparison' => [
                'addedChange' => $addedComparison,
                'removedChange' => $removedComparison,
            ],
        ];
    }

    private function getMonthlyReport(): array
    {
        $thisMonthStart = now()->startOfMonth();
        $lastMonthStart = now()->subMonth()->startOfMonth();
        $lastMonthEnd = now()->subMonth()->endOfMonth();

        $thisMonthAdded = Inventory::where('change', '>', 0)
            ->where('created_at', '>=', $thisMonthStart)
            ->sum('change');

        $thisMonthRemoved = abs(Inventory::where('change', '<', 0)
            ->where('created_at', '>=', $thisMonthStart)
            ->sum('change'));

        $lastMonthAdded = Inventory::where('change', '>', 0)
            ->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])
            ->sum('change');

        $lastMonthRemoved = abs(Inventory::where('change', '<', 0)
            ->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])
            ->sum('change'));


        $thisMonthAddedItems = Inventory::select('inventories.product_id', DB::raw('SUM(inventories.change) as qty'), 'products.name', 'products.sku')
            ->join('products', 'products.id', '=', 'inventories.product_id')
            ->where('inventories.change', '>', 0)
            ->where('inventories.created_at', '>=', $thisMonthStart)
            ->groupBy('inventories.product_id', 'products.name', 'products.sku')
            ->get()
            ->map(fn($i) => [
                'product_id' => $i->product_id,
                'name' => $i->name,
                'sku' => $i->sku,
                'qty' => (int) $i->qty,
            ])->toArray();

        $thisMonthRemovedItems = Inventory::select('inventories.product_id', DB::raw('SUM(inventories.change) as qty'), 'products.name', 'products.sku')
            ->join('products', 'products.id', '=', 'inventories.product_id')
            ->where('inventories.change', '<', 0)
            ->where('inventories.created_at', '>=', $thisMonthStart)
            ->groupBy('inventories.product_id', 'products.name', 'products.sku')
            ->get()
            ->map(fn($i) => [
                'product_id' => $i->product_id,
                'name' => $i->name,
                'sku' => $i->sku,
                'qty' => abs((int) $i->qty),
            ])->toArray();

        $lastMonthAddedItems = Inventory::select('inventories.product_id', DB::raw('SUM(inventories.change) as qty'), 'products.name', 'products.sku')
            ->join('products', 'products.id', '=', 'inventories.product_id')
            ->where('inventories.change', '>', 0)
            ->whereBetween('inventories.created_at', [$lastMonthStart, $lastMonthEnd])
            ->groupBy('inventories.product_id', 'products.name', 'products.sku')
            ->get()
            ->map(fn($i) => [
                'product_id' => $i->product_id,
                'name' => $i->name,
                'sku' => $i->sku,
                'qty' => (int) $i->qty,
            ])->toArray();

        $lastMonthRemovedItems = Inventory::select('inventories.product_id', DB::raw('SUM(inventories.change) as qty'), 'products.name', 'products.sku')
            ->join('products', 'products.id', '=', 'inventories.product_id')
            ->where('inventories.change', '<', 0)
            ->whereBetween('inventories.created_at', [$lastMonthStart, $lastMonthEnd])
            ->groupBy('inventories.product_id', 'products.name', 'products.sku')
            ->get()
            ->map(fn($i) => [
                'product_id' => $i->product_id,
                'name' => $i->name,
                'sku' => $i->sku,
                'qty' => abs((int) $i->qty),
            ])->toArray();

        $addedComparison = $lastMonthAdded > 0 ? round((($thisMonthAdded - $lastMonthAdded) / $lastMonthAdded) * 100, 2) : 0;
        $removedComparison = $lastMonthRemoved > 0 ? round((($thisMonthRemoved - $lastMonthRemoved) / $lastMonthRemoved) * 100, 2) : 0;

        return [
            'thisMonth' => [
                'added' => (int)$thisMonthAdded,
                'removed' => (int)$thisMonthRemoved,
                'net' => (int)($thisMonthAdded - $thisMonthRemoved),
                'totalProducts' => Product::count(),
                'totalStock' => (int) Product::sum('quantity'),
                'itemsAdded' => $thisMonthAddedItems,
                'itemsRemoved' => $thisMonthRemovedItems,
            ],
            'lastMonth' => [
                'added' => (int)$lastMonthAdded,
                'removed' => (int)$lastMonthRemoved,
                'net' => (int)($lastMonthAdded - $lastMonthRemoved),
                'itemsAdded' => $lastMonthAddedItems,
                'itemsRemoved' => $lastMonthRemovedItems,
            ],
            'comparison' => [
                'addedChange' => $addedComparison,
                'removedChange' => $removedComparison,
            ],
        ];
    }
}
