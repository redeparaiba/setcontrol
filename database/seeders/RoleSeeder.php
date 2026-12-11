<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Root',
                'slug' => 'root',
                'description' => 'Acesso total ao sistema',
            ],
            [
                'name' => 'Administrador',
                'slug' => 'admin',
                'description' => 'Gerenciamento geral',
            ],
            [
                'name' => 'Gestor',
                'slug' => 'gestor',
                'description' => 'Acesso ao dashboard e funcionalidades de usuário',
            ],
            [
                'name' => 'Usuário',
                'slug' => 'user',
                'description' => 'Uso operacional',
            ],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['slug' => $role['slug']],
                [
                    'name' => $role['name'],
                    'description' => $role['description'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
