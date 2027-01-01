<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->orderBy('name')->get();
        $inTotal = StockMovement::where('type', 'in')->sum('quantity');
        $outTotal = StockMovement::where('type', 'out')->sum('quantity');
        $stockValue = $products->sum(fn ($p) => $p->quantity * $p->cost_price);
        return view('reports.index', compact('products', 'inTotal', 'outTotal', 'stockValue'));
    }

    public function export(): StreamedResponse
    {
        $products = Product::with('category')->orderBy('name')->get();
        return response()->streamDownload(function () use ($products) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['SKU', 'Product', 'Category', 'Brand', 'Quantity', 'Unit', 'Reorder Level', 'Cost Price', 'Stock Value', 'Location']);
            foreach ($products as $p) {
                fputcsv($out, [$p->sku, $p->name, $p->category?->name, $p->brand, $p->quantity, $p->unit, $p->reorder_level, $p->cost_price, $p->quantity * $p->cost_price, $p->location]);
            }
            fclose($out);
        }, 'cleanstock-inventory.csv', ['Content-Type' => 'text/csv']);
    }
}
