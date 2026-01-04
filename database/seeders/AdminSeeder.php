<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Masuka Nasrin Pinki',
            'email' => 'masukanasrinpinki99@gmail.com',
            'password' => bcrypt('pinki2645')
        ]);

    }
}
