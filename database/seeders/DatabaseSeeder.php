<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ft.ac.id'],
            [
                'name' => 'Admin Fakultas Teknik',
                'password' => Hash::make('AdminFT123!'),
            ]
        );

        $this->call([
            PortalSeeder::class,
        ]);
    }
}