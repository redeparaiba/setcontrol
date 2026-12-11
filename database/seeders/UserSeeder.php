<?php

// Usuarios de desenvolvimento criados abaixo. Nao utilize estas contas em producao.
// Documente credenciais locais apenas em ambiente seguro (ex.: .env.testing nao versionado).

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $rootRole = DB::table('roles')->where('slug', 'root')->first();
        $adminRole = DB::table('roles')->where('slug', 'admin')->first();
        $userRole = DB::table('roles')->where('slug', 'user')->first();

        User::updateOrCreate(
            ['email' => 'root@setcon.local'],
            [
                'role_id' => $rootRole->id,
                'name' => 'Root Administrator',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@setcon.local'],
            [
                'role_id' => $adminRole->id,
                'name' => 'Admin User',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@setcon.local'],
            [
                'role_id' => $userRole->id,
                'name' => 'Usuário Padrão',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'active' => true,
            ]
        );
    }
}
