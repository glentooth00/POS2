<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\QaStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class QaStockController extends Controller
{
    public function index()
    {
        $qaStocks = QaStock::with(['product', 'recorder'])
            ->latest()
            ->paginate(15);

        $products = Product::orderBy('name')->get();

        $totalRecords = QaStock::count();

        $totalDamaged = QaStock::sum('quantity');

        return view('pages.qa-stocks.index', compact(
            'qaStocks',
            'products',
            'totalRecords',
            'totalDamaged'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => [
                'required',
                'exists:products,id',
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
            'reason' => [
                'required',
                Rule::in([
                    'Damaged',
                    'Wet',
                    'Defective',
                    'Expired',
                    'Other',
                ]),
            ],
            'remarks' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        try {
            DB::transaction(function () use ($validated) {

                $product = Product::whereKey($validated['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($validated['quantity'] > $product->stock_quantity) {
                    throw new \RuntimeException(
                        'The QA quantity cannot exceed the available stock.'
                    );
                }

                // Deduct damaged quantity from available inventory.
                $product->decrement(
                    'stock_quantity',
                    $validated['quantity']
                );

                // Save QA stock history.
                QaStock::create([
                    'product_id' => $product->id,
                    'quantity' => $validated['quantity'],
                    'reason' => $validated['reason'],
                    'remarks' => $validated['remarks'] ?? null,
                    'recorded_by' => auth()->id(),
                ]);
            });

            return redirect()
                ->route('qa-stocks.index')
                ->with('success', 'QA stock recorded and inventory deducted successfully.');

        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors(['quantity' => $e->getMessage()]);
        }
    }
}
