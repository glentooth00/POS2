
<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class SaleHistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with([
            'customer',
            'cashier',
            'items',
        ])->latest('created_at');

        // Search receipt, customer, cashier, or sold products.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('receipt_no', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customer) use ($search) {
                        $customer->where('customer_name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('cashier', function ($cashier) use ($search) {
                        $cashier->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('items', function ($items) use ($search) {
                        $items->where('product_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sales = $query->paginate(15)->withQueryString();

        $todaySales = Sale::whereDate('created_at', today())
            ->where('status', 'completed');

        $todayCount = (clone $todaySales)->count();
        $todayTotal = (clone $todaySales)->sum('total_amount');

        $totalTransactions = Sale::count();

        return view('pages.sales-history.index', compact(
            'sales',
            'todayCount',
            'todayTotal',
            'totalTransactions'
        ));
    }
}
