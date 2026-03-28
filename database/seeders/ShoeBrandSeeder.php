<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShoeBrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('shoe_brands')->insert([
    ['name' => 'Nike', 'average_sales' => 320],
    ['name' => 'Adidas', 'average_sales' => 280],
    ['name' => 'Puma', 'average_sales' => 150],
    ['name' => 'Reebok', 'average_sales' => 110],
    ['name' => 'Skechers', 'average_sales' => 140],
    ['name' => 'Gucci', 'average_sales' => 90],
    ['name' => 'Asics', 'average_sales' => 170],
]);

    }
}
