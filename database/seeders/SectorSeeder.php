<?php

namespace Database\Seeders;

use App\Models\Sector;
use Illuminate\Database\Seeder;

class SectorSeeder extends Seeder
{
    public function run(): void
    {
        $sectors = [
            ['name' => 'UPJ', 'description' => 'Unidade de Produção Jornalística'],
            ['name' => 'Tecnologia', 'description' => 'Setor de Tecnologia da Informação'],
            ['name' => 'Redação', 'description' => 'Setor de Redação e Conteúdo'],
            ['name' => 'Comercial', 'description' => 'Setor Comercial e Vendas'],
        ];

        foreach ($sectors as $sector) {
            Sector::updateOrCreate(
                ['name' => $sector['name']],
                array_merge($sector, ['is_active' => true])
            );
        }
    }
}
