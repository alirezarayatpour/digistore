<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'مهرداد رعیت پور',
            'mobile' => '09193972162',
            'password' => Hash::make('123123123'),
            'mobile_verified_at' => now(),
            'email' => 'mehrdad@gmail.com',
            'email_verified_at' => now(),
            'userType' => 'admin',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
