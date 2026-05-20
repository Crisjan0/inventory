<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Transaction::sum('total_amount');
        $totalTransactions = Transaction::count();
        
        $totalItemsCount = Item::count();
        $totalInventoryValue = Item::selectRaw('SUM(price * quantity) as total_value')->value('total_value') ?? 0;
        
        $lowStockItemsCount = Item::where('quantity', '<=', 10)->count();
        $lowStockItems = Item::where('quantity', '<=', 10)->take(5)->get();
        
        $recentTransactions = Transaction::with('items')->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalRevenue', 
            'totalTransactions', 
            'totalItemsCount', 
            'totalInventoryValue', 
            'lowStockItemsCount',
            'lowStockItems',
            'recentTransactions'
        ));
    }
}
