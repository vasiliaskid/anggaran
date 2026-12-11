<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator BPKPD',
                'email' => null,
                'password' => 'password',
                'role' => 'admin',
                'opd' => 'Badan Pengelolaan Keuangan dan Pendapatan Daerah',
            ]
        );
    }
}
