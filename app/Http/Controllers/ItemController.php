<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Stock;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::orderBy('name')->paginate(20);
        return view('items.index', compact('items'));
    }

    public function show(Item $item)
    {
        $stockHistory = $item->stocks()->with('user')->latest()->paginate(10);
        return view('items.show', compact('item', 'stockHistory'));
    }

    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sku' => 'nullable|string|unique:items,sku',
            'name' => 'required|string',
            'description' => 'nullable|string',
            'quantity' => 'nullable|integer|min:0',
            'cost' => 'nullable|numeric',
        ]);

        $data['quantity'] = $data['quantity'] ?? 0;
        Item::create($data);

        return redirect()->route('items.index')->with('success', 'Item berhasil dibuat.');
    }

    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'sku' => "nullable|string|unique:items,sku,{$item->id}",
            'name' => 'required|string',
            'description' => 'nullable|string',
            'quantity' => 'nullable|integer|min:0',
            'cost' => 'nullable|numeric',
        ]);

        $item->update($data);

        return redirect()->route('items.index')->with('success', 'Item berhasil diupdate.');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return back()->with('success', 'Item berhasil dihapus.');
    }
}