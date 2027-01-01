<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@cleanstock.test'],
            ['name' => 'System Administrator', 'password' => 'password', 'role' => 'admin']
        );

        $names = [
            'Laundry Detergent', 'Dishwashing', 'Toilet Cleaner',
            'Floor Cleaner', 'Hand Soap', 'Fabric Softener', 'Bleach'
        ];
        foreach ($names as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        $supplier = Supplier::firstOrCreate(
            ['name' => 'Sample Cleaning Supplies Co.'],
            ['contact_person' => 'Warehouse Sales', 'phone' => '012 000 000']
        );

        $samples = [
            ['SKU-DET-001', 'Fresh Laundry Detergent 1L', 'Laundry Detergent', 'FreshHome', 'bottle', 2.50, 3.50, 10],
            ['SKU-DISH-001', 'Lemon Dishwashing Liquid 500ml', 'Dishwashing', 'LemonPro', 'bottle', 1.20, 1.80, 12],
            ['SKU-TOI-001', 'Bathroom Toilet Cleaner 750ml', 'Toilet Cleaner', 'CleanMax', 'bottle', 1.70, 2.40, 8],
            ['SKU-FLO-001', 'Pine Floor Cleaner 5L', 'Floor Cleaner', 'PineCare', 'canister', 5.00, 6.50, 6],
            ['SKU-HAND-001', 'Antibacterial Hand Soap 250ml', 'Hand Soap', 'PureHands', 'bottle', 0.90, 1.40, 15],
        ];

        foreach ($samples as [$sku, $name, $category, $brand, $unit, $cost, $price, $qty]) {
            Product::firstOrCreate(['sku' => $sku], [
                'category_id' => Category::where('name', $category)->first()->id,
                'name' => $name, 'brand' => $brand, 'unit' => $unit,
                'cost_price' => $cost, 'selling_price' => $price,
                'quantity' => $qty, 'reorder_level' => 5, 'location' => 'A-01',
                'description' => 'Sample inventory item', 'is_active' => true,
            ]);
        }
    }
}
