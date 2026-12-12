<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook',   'price' => 3.50,  'stock' => 40],
            ['name' => 'Pen',        'price' => 1.25,  'stock' => 120],
            ['name' => 'Backpack',   'price' => 24.99, 'stock' => 10],
            ['name' => 'Calculator', 'price' => 12.00, 'stock' => 15],
            ['name' => 'USB Drive',  'price' => 8.75,  'stock' => 30],
            ['name' => 'Highlighter','price' => 0.95,  'stock' => 80],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}