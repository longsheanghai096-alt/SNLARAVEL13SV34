<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('categories')->insert([
            [
                'categoryname' => 'Food',
                'description' => 'Add Food'
            ],
            [
                'categoryname' => 'Soft Drinks',
                'description' => 'Add Soft Drinks'
            ],
            [
                'categoryname' => 'Beer',
                'description' => 'Add Beer'
            ]
        ]);
    }
}