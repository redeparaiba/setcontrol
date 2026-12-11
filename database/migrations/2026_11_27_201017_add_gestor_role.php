<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('roles')->insertOrIgnore([
            'name'        => 'Gestor',
            'slug'        => 'gestor',
            'description' => 'Acesso ao dashboard e funcionalidades de usuário',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('roles')->where('slug', 'gestor')->delete();
    }
};
