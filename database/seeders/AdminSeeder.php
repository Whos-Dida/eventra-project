<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $name = env('ADMIN_NAME');
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! is_string($name) || ! is_string($email) || ! is_string($password)) {
            $this->command?->warn('Seeding administrator dilewati: set ADMIN_NAME, ADMIN_EMAIL, dan ADMIN_PASSWORD.');

            return;
        }

        $admin = User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        );

        $role = Role::query()->where('slug', 'administrator')->firstOrFail();
        $admin->roles()->syncWithoutDetaching([$role->id]);
    }
}
