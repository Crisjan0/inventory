<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $filterMonth = $request->input('month', now()->month);
        $filterYear = $request->input('year', now()->year);

        $transactions = Transaction::with('items')
            ->when($search, function($query, $search) {
                $cleanSearch = ltrim($search, '#');
                $idSearch = intval($cleanSearch);
                return $query->where('id', 'like', "%{$idSearch}%")
                             ->orWhere('id', 'like', "%{$cleanSearch}%");
            })
            ->when($filterMonth && $filterYear, function($query) use ($filterMonth, $filterYear) {
                return $query->whereMonth('created_at', $filterMonth)
                             ->whereYear('created_at', $filterYear);
            })
            ->latest()
            ->paginate(10);

        if ($search) {
            $transactions->appends(['search' => $search]);
        }
        if ($filterMonth) {
            $transactions->appends(['month' => $filterMonth, 'year' => $filterYear]);
        }

        $bestSellers = \App\Models\TransactionItem::whereMonth('created_at', $filterMonth)
            ->whereYear('created_at', $filterYear)
            ->select('item_name', \Illuminate\Support\Facades\DB::raw('SUM(quantity) as total_sold'))
            ->groupBy('item_name')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();
            
        $monthsName = date('F', mktime(0, 0, 0, $filterMonth, 10));

        return view('transactions.index', compact('transactions', 'search', 'bestSellers', 'filterMonth', 'filterYear', 'monthsName'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('items');
        return view('transactions.show', compact('transaction'));
    }
}
