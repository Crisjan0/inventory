<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $items = Item::when($search, function($query, $search) {
            return $query->where('item_name', 'like', "%{$search}%")
                         ->orWhere('id', 'like', "%{$search}%");
        })->latest()->paginate(10);

        if ($search) {
            $items->appends(['search' => $search]);
        }

        $lowStockItems = Item::where('quantity', '<=', 10)->get();
        
        $stockData = Item::orderBy('quantity', 'desc')->take(10)->get(['item_name', 'quantity']);
        
        return view('items.index', compact('items', 'lowStockItems', 'search', 'stockData'));
    }

    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $item = Item::create($validated);
        
        // Use the item's details as the QR Code content
        $qrContent = json_encode([
            'id' => $item->id, 
            'name' => $item->item_name,
            'price' => $item->price
        ]);
        
        $item->update(['qr_code' => $qrContent]);

        return redirect()->route('items.index')->with('success', 'Item created successfully.');
    }

    public function show(Item $item)
    {
        return view('items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $item->update($validated);

        // Update QR Content if details changed
        $qrContent = json_encode([
            'id' => $item->id, 
            'name' => $item->item_name,
            'price' => $item->price
        ]);
        $item->update(['qr_code' => $qrContent]);

        return redirect()->route('items.index')->with('success', 'Item updated successfully.');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Item deleted successfully.');
    }
}
