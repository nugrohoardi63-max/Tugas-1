<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (! Auth::check()) {
            return view('home');
        }

        $stats = [
            'categories'   => Category::count(),
            'products'     => Product::count(),
            'total_stock'  => Product::sum('stock'),
            'transactions' => Transaction::count(),
            'stock_in'     => Transaction::where('type', 'in')->sum('amount'),
            'stock_out'    => Transaction::where('type', 'out')->sum('amount'),
        ];

        $recentTransactions = Transaction::with(['product.category', 'user'])
            ->latest()
            ->take(5)
            ->get();

        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(5)
            ->get();

        return view('home', compact('stats', 'recentTransactions', 'lowStockProducts'));
    }
}
