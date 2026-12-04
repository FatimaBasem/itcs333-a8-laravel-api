<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
    $items = [
        ["name" => "Book",   "price" => 5.00,  "stock" => 20],
        ["name" => "Pen",    "price" => 0.50,  "stock" => 100],    ["name" => "Bag",    "price" => 18.00, "stock" => 15],
        ["name" => "Bottle", "price" => 4.25,  "stock" => 60],
        ["name" => "Lamp",   "price" => 12.00, "stock" => 8],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
