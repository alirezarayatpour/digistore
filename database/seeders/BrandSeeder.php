<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::connection('mysql-products')->table('brands')->insert([
            [
                'title' => 'سامسونگ',
                'slug' => 'سامسونگ',
                'image' => 'Frontend/img/samsung.png',
                'isActive' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'شیائومی',
                'slug' => 'شیائومی',
                'image' => 'Frontend/img/xiaomi.png',
                'isActive' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
