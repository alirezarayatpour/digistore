<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ColorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::connection('mysql-products')->table('colors')->insert([
            [
                'title' => 'مشکی',
                'slug' => 'مشکی',
                'value' => '#000000',
                'isActive' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'قرمز',
                'slug' => 'قرمز',
                'value' => '#FF0000',
                'isActive' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
