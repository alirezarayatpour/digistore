<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GuarantySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::connection('mysql-products')->table('guaranties')->insert([
            [
                'title' => 'گارانتی 12 ماهه تست 1',
                'slug' => 'گارانتی-12-ماهه-تست-1',
                'isActive' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'گارانتی 12 ماهه تست 2',
                'slug' => 'گارانتی-12-ماهه-تست-2',
                'isActive' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
