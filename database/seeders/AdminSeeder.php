<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(

            [
                'email' => 'starfinzalukhu@gmail.com',
            ],

            [
                'name' => 'Starfin Juang Zalukhu',

                'email' => 'starfinzalukhu@gmail.com',

                'password' => Hash::make('star12345'),

                'role' => 'admin',
            ]

        );
    }
}