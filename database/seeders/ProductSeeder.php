<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            'Coffee' => [
                ['CF001', 'Espresso', 18000, 50],
                ['CF002', 'Americano', 20000, 50],
                ['CF003', 'Cappuccino', 25000, 50],
                ['CF004', 'Cafe Latte', 28000, 50],
                ['CF005', 'Caramel Macchiato', 32000, 40],
                ['CF006', 'Kopi Susu Quiete', 25000, 60],
            ],

            'Non-Coffee' => [
                ['NC001', 'Matcha Latte', 28000, 40],
                ['NC002', 'Chocolate', 25000, 40],
                ['NC003', 'Red Velvet', 27000, 30],
                ['NC004', 'Taro Latte', 25000, 30],
                ['NC005', 'Lemon Tea', 18000, 50],
                ['NC006', 'Lychee Tea', 22000, 40],
            ],

            'Snack' => [
                ['SN001', 'French Fries', 20000, 30],
                ['SN002', 'Croissant', 22000, 20],
                ['SN003', 'Onion Ring', 20000, 25],
                ['SN004', 'Chicken Nuggets', 25000, 30],
            ],

            'Food' => [
                ['FD001', 'Chicken Rice Bowl', 35000, 30],
                ['FD002', 'Spaghetti Bolognese', 38000, 25],
                ['FD003', 'Nasi Goreng Quiete', 32000, 30],
                ['FD004', 'Chicken Katsu', 35000, 25],
            ],
        ];

        foreach ($menus as $categoryName => $products) {

            $category = Category::where(
                'name',
                $categoryName
            )->firstOrFail();

            foreach ($products as $product) {

                Product::firstOrCreate(
                    ['code' => $product[0]],
                    [
                        'category_id' => $category->id,
                        'name' => $product[1],
                        'description' => $product[1]
                            . ' pilihan Quiete Caffe.',
                        'price' => $product[2],
                        'stock' => $product[3],
                        'minimum_stock' => 5,
                        'image' => null,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}