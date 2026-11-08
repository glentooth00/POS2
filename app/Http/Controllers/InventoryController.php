<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class InventoryController extends Controller
{

    public function index(Request $request)
    {
        $criticalLevel = max(0, (int) $request->input('critical_level', 10));
        $criticalOnly = $request->boolean('critical');
        $categoryFilter = $request->boolean('category_filter');

        $totalProducts = Product::count();

        $criticalProducts = Product::where(
            'stock_quantity',
            '<',
            $criticalLevel
        )->count();

        $query = Product::with('category');

        // Search by product description
        if ($request->filled('description')) {
            $query->where('description', 'like', '%' . $request->description . '%');
        }

        // Category filter
        if ($categoryFilter && $request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Critical stock filter using the selected level
        if ($criticalOnly) {
            $query->where('stock_quantity', '<', $criticalLevel);
        }

        $products = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('pages.inventory.index', compact(
            'products',
            'categories',
            'totalProducts',
            'criticalProducts',
            'criticalOnly',
            'categoryFilter',
            'criticalLevel'
        ));
    }


    
    public function exportExcel(Request $request)
    {
        $criticalLevel = max(0, (int) $request->input('critical_level', 10));

        $query = Product::with('category');

        // Search by product name or description
        $description = trim($request->input('description', ''));

        if ($description !== '') {
            $query->where(function ($q) use ($description) {
                $q->where('description', 'like', "%{$description}%")
                ->orWhere('name', 'like', "%{$description}%");
            });
        }

        // Category filter
        if ($request->boolean('category_filter') && $request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Critical stock filter
        if ($request->boolean('critical')) {
            $query->where('stock_quantity', '<', $criticalLevel);
        }

        $products = $query->latest()->get();

        $filename = 'stock-inventory-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($products, $criticalLevel) {
            $file = fopen('php://output', 'w');

            // Excel UTF-8 compatibility
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'Product',
                'Description',
                'Category',
                'Current Stock',
                'Unit',
                'Minimum Stock',
                'Status',
            ]);

            foreach ($products as $product) {
                fputcsv($file, [
                    $product->name,
                    $product->description ?: 'No description',
                    $product->category->name ?? 'Uncategorized',
                    $product->stock_quantity,
                    $product->unit,
                    $criticalLevel,
                    $product->stock_quantity < $criticalLevel
                        ? 'Critical'
                        : 'In Stock',
                ]);
            }

            fclose($file);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    
    public function exportPdf(Request $request)
    {
        $criticalLevel = max(0, (int) $request->input('critical_level', 10));

        $query = Product::with('category');

        // Search by product name or description
        $description = trim($request->input('description', ''));

        if ($description !== '') {
            $query->where(function ($q) use ($description) {
                $q->where('description', 'like', "%{$description}%")
                ->orWhere('name', 'like', "%{$description}%");
            });
        }

        // Category filter
        if ($request->boolean('category_filter') && $request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Critical stock filter
        if ($request->boolean('critical')) {
            $query->where('stock_quantity', '<', $criticalLevel);
        }

        $products = $query->latest()->get();

        $pdf = Pdf::loadView('pages.inventory.export-pdf', [
            'products' => $products,
            'criticalLevel' => $criticalLevel,
        ])->setPaper('a4', 'landscape');

        return $pdf->download(
            'stock-inventory-' . now()->format('Y-m-d-His') . '.pdf'
        );
    }


}