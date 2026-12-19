<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@casezero.test'],
            [
                'name' => 'CaseZero Administrator',
                'password' => Hash::make(env('CASEZERO_ADMIN_PASSWORD')),
                'role' => 'admin',
            ]
        );
    }
}