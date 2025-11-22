<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    public function createIn()
    {
        $items = Item::orderBy('name')->get();
        return view('stock.in', compact('items')); // Pastikan ini 'stock.in'
    }

    public function storeIn(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string|max:255'
        ]);

        $item = Item::findOrFail($request->item_id);
        
        // Update item quantity
        $item->quantity += $request->quantity;
        $item->save();

        // Create stock transaction
        Stock::create([
            'item_id' => $request->item_id,
            'type' => 'in',
            'quantity' => $request->quantity,
            'note' => $request->note,
            'reference' => 'STOCK_IN_' . time(),
            'user_id' => Auth::id()
        ]);

        return redirect()->route('items.index')->with('success', 'Stok masuk berhasil dicatat.');
    }

    public function createOut()
    {
        $items = Item::orderBy('name')->get();
        return view('stock.out', compact('items')); // Pastikan ini 'stock.out'
    }

    public function storeOut(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'note' => 'required|string|max:255'
        ]);

        $item = Item::findOrFail($request->item_id);

        // Check if sufficient stock
        if ($item->quantity < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $item->quantity);
        }

        // Update item quantity
        $item->quantity -= $request->quantity;
        $item->save();

        // Create stock transaction
        Stock::create([
            'item_id' => $request->item_id,
            'type' => 'out',
            'quantity' => $request->quantity,
            'note' => $request->note,
            'reference' => 'STOCK_OUT_' . time(),
            'user_id' => Auth::id()
        ]);

        return redirect()->route('items.index')->with('success', 'Stok keluar berhasil dicatat.');
    }
}