<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\StockMovement;

class DashboardController extends Controller
{ 
    public function index()
    {
        $productsCount = Product::count();

        $units = Product::sum('quantity');

        $suppliersCount = Supplier::count();

        $lowStockProducts = Product::whereColumn(
            'quantity',
            '<=',
            'reorder_level'
        )->get();

        $lowStockCount = $lowStockProducts->count();

        $recentMovements = StockMovement::with('product')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'productsCount',
            'units',
            'suppliersCount',
            'lowStockProducts',
            'lowStockCount',
            'recentMovements'
        ));
    }
}
