<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        DB::table('permissions')->insertOrIgnore([
            'name' => 'Manage content',
            'slug' => 'content.manage',
            'module' => 'content',
            'description' => 'Manage the Kipanya Tell A Vision video catalogue and theme playlists.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $superAdminId = DB::table('roles')->where('slug', 'super_admin')->value('id');
        $permissionId = DB::table('permissions')->where('slug', 'content.manage')->value('id');

        if ($superAdminId && $permissionId) {
            DB::table('role_permission')->insertOrIgnore([
                'role_id' => $superAdminId,
                'permission_id' => $permissionId,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('permissions')->where('slug', 'content.manage')->delete();
    }
};
