<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function index()
    {
        $movements = StockMovement::with(['product', 'user', 'supplier'])
            ->orderByDesc('movement_date')
            ->paginate(10);

        return view('stock.index', compact('movements'));
    }

    public function create()
    {
        $products = Product::all();
        $suppliers = Supplier::all();

        return view('stock.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id'    => 'required|exists:products,id',
            'supplier_id'   => 'nullable|exists:suppliers,id',
            'type'          => 'required|string',
            'quantity'      => 'required|integer|min:1',
            'movement_date' => 'required|date',
            'notes'         => 'nullable|string',
        ]);

        $data['user_id'] = auth()->id();

        StockMovement::create($data);

        return back()->with('success', 'Stock movement saved.');
    }
}