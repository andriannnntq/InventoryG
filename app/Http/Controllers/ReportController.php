<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Stock;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        // Load items dengan stocks
        $items = Item::with('stocks')->orderBy('name')->get();

        // Calculate totals
        $items->each(function($item) {
            $item->stock_in_sum = $item->stocks->where('type', 'in')->sum('quantity');
            $item->stock_out_sum = $item->stocks->where('type', 'out')->sum('quantity');
        });

        return view('reports.index', compact('items'));
    }

    public function transactions()
    {
        $transactions = Stock::with(['item', 'user'])
            ->latest()
            ->paginate(20);

        return view('reports.transactions', compact('transactions'));
    }
}