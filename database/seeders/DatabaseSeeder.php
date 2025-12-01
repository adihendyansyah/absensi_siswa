<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::factory()->create([
            'name' => 'Guru Admin',
            'email' => 'guruadmin@gmail.com',
            'password' => Hash::make('guruadmin123'),
            'role' => 'guru',
            'siswa_id' => null,
        ]);

        User::factory()->create([
            'name' => 'Maulana Adi Hendyansyah',
            'email' => 'maulanaadi@gmail.com',
            'password' => Hash::make('maulanaadi123'),
            'role' => 'siswa',
            'siswa_id' => 1,
        ]);
    }
}
