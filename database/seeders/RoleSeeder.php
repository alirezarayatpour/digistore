<?php

namespace Database\Seeders;

use App\Models\Admin\permissions\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('roles')->insert([
            [
                'title' => 'super-admin',
                'description' => 'مدیر سیستم',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'admin',
                'description' => 'مدیر سایت',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        foreach(Permission::all() as $permission){
            DB::table('permission_role')->insert([
                [
                    'role_id' => '1',
                    'permission_id' => $permission->id,
                ],
            ]);
        }

        DB::table('role_user')->insert([
            [
                'role_id' => '1',
                'user_id' => '1',
            ],
        ]);
    }
}
