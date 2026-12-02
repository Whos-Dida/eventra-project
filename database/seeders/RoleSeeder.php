<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'Guest', 'slug' => 'guest'],
            ['name' => 'Participant', 'slug' => 'participant'],
            ['name' => 'Organizer / Scanner', 'slug' => 'organizer'],
            ['name' => 'Administrator', 'slug' => 'administrator'],
        ];

        foreach ($roles as $role) {
            Role::query()->updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
