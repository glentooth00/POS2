<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

    public function index(Request $request)
    {
        $today = now()->startOfDay();
        $yesterday = $today->copy()->subDay();

        // Critical stock threshold.
        $criticalLevel = 10;

        // Today's sales.
        $todaySales = Sale::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->sum('total_amount');

        // Yesterday's sales.
        $yesterdaySales = Sale::whereDate('created_at', $yesterday)
            ->where('status', 'completed')
            ->sum('total_amount');

        // Today's transactions.
        $todayTransactions = Sale::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->count();

        // Yesterday's transactions.
        $yesterdayTransactions = Sale::whereDate('created_at', $yesterday)
            ->where('status', 'completed')
            ->count();

        // Percentage comparison helper.
        $percentageChange = function ($current, $previous) {
            if ($previous == 0) {
                return $current > 0 ? '+100%' : '0%';
            }

            $change = (($current - $previous) / $previous) * 100;

            return ($change > 0 ? '+' : '') . number_format($change, 1) . '%';
        };

        // Product statistics.
        $totalProducts = Product::count();

        $productsAddedThisMonth = Product::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Low stock products.
        $lowStockQuery = Product::where('stock_quantity', '<', $criticalLevel);

        $lowStockCount = (clone $lowStockQuery)->count();

        // Sales chart period.
        $period = $request->query('period', 'week');

        if (!in_array($period, ['week', 'month', 'year'])) {
            $period = 'week';
        }

        $periodStart = now();
        $periodEnd = now();

        if ($period === 'week') {
            $periodStart->startOfWeek();
            $periodEnd->endOfWeek();
        } elseif ($period === 'month') {
            $periodStart->startOfMonth();
            $periodEnd->endOfMonth();
        } else {
            $periodStart->startOfYear();
            $periodEnd->endOfYear();
        }

        // Retrieve sales grouped by date.
        $salesByDate = Sale::where('status', 'completed')
            ->whereBetween('created_at', [
                $periodStart->copy()->startOfDay(),
                $periodEnd->copy()->endOfDay(),
            ])
            ->selectRaw('DATE(created_at) as sale_date, SUM(total_amount) as total')
            ->groupBy('sale_date')
            ->pluck('total', 'sale_date');

        $chartBars = [];

        if ($period === 'week' || $period === 'month') {
            $cursor = $periodStart->copy();

            while ($cursor->lte($periodEnd)) {
                $date = $cursor->toDateString();

                $chartBars[] = [
                    'day' => $period === 'week'
                        ? $cursor->format('D')
                        : $cursor->format('d'),
                    'amount' => (float) ($salesByDate[$date] ?? 0),
                ];

                $cursor->addDay();
            }
        } else {
            // Yearly sales grouped by month.
            $yearlySales = Sale::where('status', 'completed')
                ->whereYear('created_at', $periodStart->year)
                ->selectRaw('MONTH(created_at) as sale_month, SUM(total_amount) as total')
                ->groupBy('sale_month')
                ->pluck('total', 'sale_month');

            for ($month = 1; $month <= 12; $month++) {
                $chartBars[] = [
                    'day' => Carbon::create($periodStart->year, $month, 1)->format('M'),
                    'amount' => (float) ($yearlySales[$month] ?? 0),
                ];
            }
        }

        // Calculate chart bar heights.
        $chartMaximum = max(
            collect($chartBars)->max('amount') ?? 0,
            1
        );

        foreach ($chartBars as &$bar) {
            $bar['height'] = $bar['amount'] > 0
                ? max(5, ($bar['amount'] / $chartMaximum) * 100)
                : 0;
        }

        unset($bar);

        $salesOverviewTotal = collect($chartBars)->sum('amount');

        // Previous period comparison.
        $previousStart = $periodStart->copy();
        $previousEnd = $periodEnd->copy();

        if ($period === 'week') {
            $previousStart->subWeek();
            $previousEnd->subWeek();
        } elseif ($period === 'month') {
            $previousStart->subMonth();
            $previousEnd->subMonth();
        } else {
            $previousStart->subYear();
            $previousEnd->subYear();
        }

        $previousPeriodSales = Sale::where('status', 'completed')
            ->whereBetween('created_at', [
                $previousStart->copy()->startOfDay(),
                $previousEnd->copy()->endOfDay(),
            ])
            ->sum('total_amount');

        $salesOverviewChange = $percentageChange(
            $salesOverviewTotal,
            $previousPeriodSales
        );

        $periodLabels = [
            'week' => 'This Week',
            'month' => 'This Month',
            'year' => 'This Year',
        ];

        // Recent completed transactions.
        $recentTransactions = Sale::with(['customer', 'items'])
            ->where('status', 'completed')
            ->latest('created_at')
            ->take(5)
            ->get()
            ->map(function ($sale) {
                return [
                    'id' => $sale->receipt_no,
                    'customer' => $sale->customer?->customer_name ?? 'Walk-in Customer',
                    'date' => $sale->created_at->format('M d, Y h:i A'),
                    'items' => $sale->items->count(),
                    'amount' => '₱' . number_format((float) $sale->total_amount, 2),
                    'status' => ucfirst($sale->status),
                ];
            })
            ->toArray();

        // Actual low-stock products.
        $lowStock = (clone $lowStockQuery)
            ->with('category')
            ->orderBy('stock_quantity')
            ->take(5)
            ->get()
            ->map(function ($product) {
                return [
                    'name' => $product->name,
                    'sku' => $product->category?->name ?? '—',
                    'stock' => $product->stock_quantity,
                ];
            })
            ->toArray();

        // Dashboard statistics.
        // Keys match the existing Blade section.
        $stats = [
            [
                'title' => "Today's Sales",
                'value' => '₱' . number_format((float) $todaySales, 2),
                'change' => $percentageChange($todaySales, $yesterdaySales),
                'description' => 'Compared to yesterday',
                'color' => 'blue',
                'icon' => 'sales',
            ],
            [
                'title' => 'Transactions',
                'value' => number_format($todayTransactions),
                'change' => $percentageChange($todayTransactions, $yesterdayTransactions),
                'description' => 'Compared to yesterday',
                'color' => 'green',
                'icon' => 'transactions',
            ],
            [
                'title' => 'Total Products',
                'value' => number_format($totalProducts),
                'change' => number_format($productsAddedThisMonth) . ' added',
                'description' => 'This month',
                'color' => 'purple',
                'icon' => 'products',
            ],
            [
                'title' => 'Low Stock Items',
                'value' => number_format($lowStockCount),
                'change' => 'Needs attention',
                'description' => 'Products running low',
                'color' => 'orange',
                'icon' => 'warning',
            ],
        ];

        return view('dashboard', compact(
            'stats',
            'chartBars',
            'recentTransactions',
            'lowStock',
            'lowStockCount',
            'salesOverviewTotal',
            'salesOverviewChange',
            'period',
            'periodLabels',
            'criticalLevel'
        ));
    }

}
