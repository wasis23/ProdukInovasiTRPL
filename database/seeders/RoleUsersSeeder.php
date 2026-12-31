<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RoleUsersSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure existing admin@trpl.id is Super Admin
        User::where('email', 'admin@trpl.id')->update(['role' => User::ROLE_SUPER_ADMIN]);

        // 2. Super Admin account
        User::updateOrCreate(
            ['email' => 'superadmin@trpl.ac.id'],
            [
                'name' => 'Super Admin TRPL',
                'password' => Hash::make('password'),
                'role' => User::ROLE_SUPER_ADMIN,
            ]
        );

        // 3. Kaprodi account
        User::updateOrCreate(
            ['email' => 'kaprodi@trpl.ac.id'],
            [
                'name' => 'Kaprodi D4 TRPL',
                'password' => Hash::make('password'),
                'role' => User::ROLE_KAPRODI,
            ]
        );

        // 4. Individual Dosen accounts linked to each Dosen record
        foreach (Dosen::all() as $dosen) {
            $email = filled($dosen->email)
                ? strtolower(trim($dosen->email))
                : Str::slug($dosen->name) . '@trpl.ac.id';

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $dosen->name,
                    'password' => Hash::make('password'),
                    'role' => User::ROLE_DOSEN,
                ]
            );

            $dosen->update(['user_id' => $user->id]);
        }
    }
}
