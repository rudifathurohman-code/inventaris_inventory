<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Pastikan tabel roles ada
        if (Schema::hasTable('roles')) {
            DB::table('roles')->insert([
                [
                    'role_name' => 'Admin',
                    'desc' => null,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'role_name' => 'Operator',
                    'desc' => null,
                    'status' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}