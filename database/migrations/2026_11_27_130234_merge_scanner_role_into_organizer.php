<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        DB::table('roles')->insertOrIgnore([
            'name' => 'Organizer / Scanner',
            'slug' => 'organizer',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $organizerRoleId = DB::table('roles')->where('slug', 'organizer')->value('id');
        $scannerRoleId = DB::table('roles')->where('slug', 'scanner')->value('id');

        if ($scannerRoleId !== null) {
            $scannerUserIds = DB::table('user_roles')
                ->where('role_id', $scannerRoleId)
                ->pluck('user_id');

            foreach ($scannerUserIds as $userId) {
                DB::table('user_roles')->insertOrIgnore([
                    'user_id' => $userId,
                    'role_id' => $organizerRoleId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            DB::table('user_roles')->where('role_id', $scannerRoleId)->delete();
            DB::table('roles')->where('id', $scannerRoleId)->delete();
        }

        DB::table('roles')->where('id', $organizerRoleId)->update([
            'name' => 'Organizer / Scanner',
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        $now = now();

        DB::table('roles')->insertOrIgnore([
            'name' => 'Scanner',
            'slug' => 'scanner',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('roles')->where('slug', 'organizer')->update([
            'name' => 'Organizer',
            'updated_at' => $now,
        ]);
    }
};
