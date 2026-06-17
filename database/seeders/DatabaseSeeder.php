<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * @return void
     */
    
    public function run(): void
    {
        // User::factory(10)->create();
        $dataNewAdmin = [
            'nik' => '1234567890',
            'name' => 'admin',
            'jeniskelamin' => 'Laki-laki',
            'alamat' => 'Jl. admin disana',
            'no_telp' => '085723780454',
            'role' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('admin123')

        ];

        User::create($dataNewAdmin);
    }
}
