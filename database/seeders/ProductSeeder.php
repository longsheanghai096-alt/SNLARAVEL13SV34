<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'productname' => 'Coca',
                'price' => '5.99',
                'quantity' => 100,
                'catid' => 2
            ],
            [
                'productname' => 'Tiger',
                'price' => '6.99',
                'quantity' => 200,
                'catid' => 3
            ],
            [
                'productname' => 'Water',
                'price' => '2.99',
                'quantity' => 400,
                'catid' => 1
            ],
            [
                'productname' => 'Fanta',
                'price' => '3.99',
                'quantity' => 500,
                'catid' => 3
            ]
        ]);
    }
}
