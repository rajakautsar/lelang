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
     */
    public function run(): void
    {
        $this->call([
            ItemSeeder::class,
        ]);
        User::factory()->create([
            'name' => 'Admin Lelang',
            'email' => 'admin@lelang.com',
            'password' => bcrypt('admin123'),
        ]);

        User::factory()->create([
            'name' => 'Peserta Budi',
            'email' => 'budi@peserta.com',
            'password' => bcrypt('budi123'),
        ]);
    }
}
