<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $userData = [
            [
                'name' => 'Erwiyana',
                'email' => 'erwi12@gmail.com',
                'password' => bcrypt('123456'),
                'role' => 'siswa'
            ],
            [
                'name' => 'siska safira',
                'email' => 'siska12@gmail.com',
                'password' => bcrypt('123456'),
                'role' => 'admin'
            ]
        ];

        foreach($userData as $key => $val){
            User::create($val);
        }
    }
}
