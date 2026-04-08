<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Product::with('category')->where('is_active', true)->where('stock', '>', 0)->get();
        return view('transactions.index', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'payment_method' => 'required|string|in:tunai,qris,transfer,split',
            'amount_paid' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
        ]);

        $subtotal = 0;
        $itemsData = [];

        foreach ($validated['items'] as $item) {
            $product = Product::findOrFail($item['product_id']);

            if ($product->stock < $item['qty']) {
                return response()->json([
                    'success' => false,
                    'message' => "Stok {$product->name} tidak mencukupi."
                ], 422);
            }

            $sub = $product->price * $item['qty'];
            $subtotal += $sub;
            $itemsData[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'price' => $product->price,
                'qty' => $item['qty'],
                'subtotal' => $sub,
            ];
        }

        $discount = $validated['discount'] ?? 0;
        $total = $subtotal - $discount;
        $change = max(0, $validated['amount_paid'] - $total);

        $storeId = Auth::user()->store_id;

        $transaction = DB::transaction(function () use (
            $itemsData, $subtotal, $discount, $total,
            $validated, $change, $storeId
        ) {
            $transaction = Transaction::create([
                'transaction_code' => 'TRX-' . strtoupper(uniqid()),
                'user_id' => Auth::id(),
                'store_id' => $storeId,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'payment_method' => $validated['payment_method'],
                'amount_paid' => $validated['amount_paid'],
                'change_amount' => $change,
                'status' => 'completed',
            ]);

            foreach ($itemsData as $item) {
                TransactionItem::create(array_merge($item, ['transaction_id' => $transaction->id]));
                // Decrement stock
                Product::where('id', $item['product_id'])->decrement('stock', $item['qty']);
            }

            return $transaction;
        });

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil!',
            'transaction_code' => $transaction->transaction_code,
            'change' => $change,
        ]);
    }

    public function history()
    {
        $transactions = Transaction::with('user', 'items')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('transactions.history', compact('transactions'));
    }
}
