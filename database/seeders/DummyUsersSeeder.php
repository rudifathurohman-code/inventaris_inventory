<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $userdata = [
            [
                'role' => 'admin',
                'username' => 'adminuser',
                'password' => bcrypt('adminpass'),
                'status' => 'active',
            ],
            [
                'role' => 'admin',
                'username' => 'operatoruser',
                'password' => bcrypt('operatorpass'),
                'status' => 'active',
            ],
            [
                'role' => 'admin',
                'username' => 'pegawaiuser',
                'password' => bcrypt('pegawaipass'),
                'status' => 'active',
            ],
        ];
        foreach ($userdata as $key => $val) {
           User::create($val); 
        }
    }
}
