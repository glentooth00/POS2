<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockEntry;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StockEntryController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));

        $entries = StockEntry::with(['supplier', 'creator'])
            ->withCount('items')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('reference_no', 'like', "%{$search}%")
                        ->orWhereHas('supplier', function ($supplierQuery) use ($search) {
                            $supplierQuery->where('supplier_name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $suppliers = Supplier::orderBy('supplier_name')->get();

        $products = Product::orderBy('name')->get([
            'id',
            'name',
            'unit',
            'stock_quantity',
            'price',
        ]);

        $totalEntries = StockEntry::count();

        $entriesToday = StockEntry::whereDate('entry_date', today())->count();

        return view('pages.stock-entries.index', compact(
            'entries',
            'suppliers',
            'products',
            'totalEntries',
            'entriesToday',
            'search'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'entry_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'required',
                'distinct',
                'exists:products,id',
            ],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_cost' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($validated) {
            $referenceNo = $this->generateReferenceNumber();

            $entry = StockEntry::create([
                'supplier_id' => $validated['supplier_id'] ?? null,
                'reference_no' => $referenceNo,
                'entry_date' => $validated['entry_date'],
                'total_amount' => 0,
                'notes' => $validated['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            $totalAmount = 0;

            foreach ($validated['items'] as $item) {
                $product = Product::whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    throw ValidationException::withMessages([
                        'items' => 'One of the selected products no longer exists.',
                    ]);
                }

                $quantity = (float) $item['quantity'];
                $unitCost = (float) $item['unit_cost'];
                $lineTotal = round($quantity * $unitCost, 2);

                $entry->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_cost' => $unitCost,
                    'line_total' => $lineTotal,
                ]);

                // Increase the product's available stock.
                $product->increment('stock_quantity', $quantity);

                $totalAmount += $lineTotal;
            }

            $entry->update([
                'total_amount' => round($totalAmount, 2),
            ]);
        });

        return redirect()
            ->route('stock-entries.index')
            ->with('success', 'Stock entry saved and inventory updated successfully.');
    }

    private function generateReferenceNumber(): string
    {
        do {
            $reference = 'SE-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        } while (StockEntry::where('reference_no', $reference)->exists());

        return $reference;
    }
}