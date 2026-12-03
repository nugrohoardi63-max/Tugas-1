<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type');

        $query = Transaction::with(['product.category', 'user'])->latest();

        if (in_array($type, ['in', 'out'], true)) {
            $query->where('type', $type);
        }

        $transactions = $query->get();

        $totalIn = Transaction::where('type', 'in')->sum('amount');
        $totalOut = Transaction::where('type', 'out')->sum('amount');
        $totalTransactions = Transaction::count();

        return view('transaction.index', compact(
            'transactions',
            'type',
            'totalIn',
            'totalOut',
            'totalTransactions'
        ));
    }

    public function create(Request $request)
    {
        $products = Product::with('category')->orderBy('name')->get();
        $selectedProductId = $request->query('product_id');

        return view('transaction.create', compact('products', 'selectedProductId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type'       => 'required|in:in,out',
            'amount'     => 'required|integer|min:1',
            'notes'      => 'nullable|string|max:1000',
        ], [
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists'   => 'Produk tidak ditemukan.',
            'type.required'       => 'Jenis transaksi wajib dipilih.',
            'type.in'             => 'Jenis transaksi harus barang masuk atau barang keluar.',
            'amount.required'     => 'Jumlah barang wajib diisi.',
            'amount.integer'      => 'Jumlah barang harus berupa angka bulat.',
            'amount.min'          => 'Jumlah barang minimal 1.',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($validated['type'] === 'out' && $product->stock < $validated['amount']) {
            return back()
                ->withErrors([
                    'amount' => "Stok tidak mencukupi. Stok tersedia untuk {$product->name} saat ini adalah {$product->stock} unit.",
                ])
                ->withInput();
        }

        DB::transaction(function () use ($validated, $product): void {
            $lockedProduct = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();

            Transaction::create([
                'product_id' => $lockedProduct->id,
                'user_id'    => Auth::id(),
                'type'       => $validated['type'],
                'amount'     => $validated['amount'],
                'notes'      => $validated['notes'] ?? null,
            ]);

            if ($validated['type'] === 'in') {
                $lockedProduct->increment('stock', $validated['amount']);
            } else {
                $lockedProduct->decrement('stock', $validated['amount']);
            }
        });

        $label = $validated['type'] === 'in' ? 'Barang Masuk' : 'Barang Keluar';

        if ($request->input('redirect_to') === 'product') {
            return redirect()
                ->route('product.show', $product->id)
                ->with('success', "Transaksi {$label} sebanyak {$validated['amount']} unit berhasil dicatat.");
        }

        return redirect()
            ->route('transaction.index')
            ->with('success', "Transaksi {$label} untuk {$product->name} berhasil dicatat.");
    }
}
