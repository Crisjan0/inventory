<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ScannerController extends Controller
{
    public function index()
    {
        return view('scanner.index');
    }

    public function processScan(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'quantity' => 'required|integer|min:1'
        ]);

        $item = \App\Models\Item::find($request->id);
        $purchaseQuantity = $request->quantity;

        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Item not found.'], 404);
        }

        if ($item->quantity < $purchaseQuantity) {
            return response()->json(['success' => false, 'message' => 'Not enough stock! Only ' . $item->quantity . ' left.'], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Item ready to add.',
            'item' => [
                'id' => $item->id,
                'name' => $item->item_name,
                'price' => $item->price,
                'purchase_quantity' => $purchaseQuantity,
                'subtotal' => $item->price * $purchaseQuantity,
                'remaining_quantity' => $item->quantity
            ]
        ]);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|integer',
            'items.*.purchase_quantity' => 'required|integer|min:1',
            'total_amount' => 'required|numeric'
        ]);

        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $transaction = \App\Models\Transaction::create([
                'total_amount' => $request->total_amount
            ]);

            foreach ($request->items as $cartItem) {
                $item = \App\Models\Item::lockForUpdate()->find($cartItem['id']);
                if (!$item || $item->quantity < $cartItem['purchase_quantity']) {
                    throw new \Exception("Not enough stock for " . ($item->item_name ?? 'Unknown Item'));
                }

                $item->decrement('quantity', $cartItem['purchase_quantity']);

                \App\Models\TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'item_id' => $item->id,
                    'item_name' => $item->item_name,
                    'quantity' => $cartItem['purchase_quantity'],
                    'price' => $item->price,
                    'subtotal' => $item->price * $cartItem['purchase_quantity']
                ]);
            }
            \Illuminate\Support\Facades\DB::commit();

            return response()->json(['success' => true, 'message' => 'Transaction completed and saved!']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }
}
