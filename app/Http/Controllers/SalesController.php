<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SalesController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get();

        $customers = Customer::orderBy('customer_name')->get();

        return view('pages.sales.index', compact(
            'products',
            'customers'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'amount_paid' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:cash,gcash,card,other'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],
            'items.*.quantity' => [
                'required',
                'numeric',
                'gt:0',
            ],
        ]);

        $sale = DB::transaction(function () use ($validated) {
            $productIds = collect($validated['items'])
                ->pluck('product_id')
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values();

            // Lock products while checking and deducting stock.
            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0;
            $saleItems = [];

            foreach ($validated['items'] as $item) {
                $product = $products->get((int) $item['product_id']);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'items' => 'One of the selected products no longer exists.',
                    ]);
                }

                $quantity = (float) $item['quantity'];
                $availableStock = (float) $product->stock_quantity;

                if ($quantity > $availableStock) {
                    throw ValidationException::withMessages([
                        'items' => "Insufficient stock for {$product->name}. Available stock: {$availableStock}.",
                    ]);
                }

                $unitPrice = (float) $product->price;
                $lineTotal = round($quantity * $unitPrice, 2);

                $subtotal += $lineTotal;

                $saleItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];
            }

            $subtotal = round($subtotal, 2);
            $discount = round((float) ($validated['discount'] ?? 0), 2);

            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'discount' => 'Discount cannot exceed the subtotal.',
                ]);
            }

            $total = round($subtotal - $discount, 2);
            $amountPaid = round((float) $validated['amount_paid'], 2);

            if ($amountPaid < $total) {
                throw ValidationException::withMessages([
                    'amount_paid' => 'The amount paid is not enough to complete this sale.',
                ]);
            }

            $sale = Sale::create([
                'receipt_no' => $this->generateReceiptNumber(),
                'customer_id' => $validated['customer_id'] ?: null,
                'user_id' => auth()->id(),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total_amount' => $total,
                'amount_paid' => $amountPaid,
                'change_amount' => round($amountPaid - $total, 2),
                'payment_method' => $validated['payment_method'],
                'status' => 'completed',
                'sold_at' => now(),
            ]);

            foreach ($saleItems as $item) {
                $product = $item['product'];

                $sale->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit' => $product->unit,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['line_total'],
                ]);

                $product->stock_quantity = round(
                    (float) $product->stock_quantity - $item['quantity'],
                    3
                );

                $product->save();
            }

            return $sale;
        });

        return redirect()
                ->route('pos.index')
                ->with('success', 'Sale completed successfully!')
                ->with('receipt_no', $sale->receipt_no);
    }

    private function generateReceiptNumber(): string
    {
        do {
            $receipt = 'POS-' . now()->format('YmdHis') . '-' . strtoupper(
                substr(bin2hex(random_bytes(3)), 0, 6)
            );
        } while (Sale::where('receipt_no', $receipt)->exists());

        return $receipt;
    }
}