<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\Kit;
use Illuminate\Database\Seeder;

class KitSeeder extends Seeder
{
    public function run(): void
    {
        $kitsData = [
            [
                'name' => 'Kit Entrevista',
                'description' => 'Kit completo para entrevistas em estúdio ou externa',
                'status' => 'available',
                'equipments' => [
                    'Câmera Sony PXW-Z90',
                    'Tripé Manfrotto 504X',
                    'Microfone Sennheiser EW 100',
                    'Iluminação Aputure 300D II',
                    'Cabo XLR Balanceado 10m',
                    'Cartão SD SanDisk 256GB',
                ],
            ],
            [
                'name' => 'Kit Reportagem',
                'description' => 'Kit para reportagens externas e cobertura jornalística',
                'status' => 'available',
                'equipments' => [
                    'Câmera Canon EOS R5',
                    'Tripé Joby GorillaPod 5K',
                    'Microfone Rode NTG4+',
                    'Gravador Zoom H6',
                    'Bateria Extra Sony BP-U60',
                    'Cabo HDMI 4K 5m',
                ],
            ],
            [
                'name' => 'Kit Streaming',
                'description' => 'Kit para transmissões ao vivo e streaming',
                'status' => 'available',
                'equipments' => [
                    'Câmera Canon EOS R5',
                    'Mesa de Corte Blackmagic ATEM Mini',
                    'Microfone Shure SM7B',
                    'Iluminação Godox SL-60W',
                    'Monitor de Campo Atomos Ninja',
                    'Cabo HDMI 4K 5m',
                ],
            ],
        ];

        foreach ($kitsData as $kitData) {
            $equipmentNames = $kitData['equipments'];
            unset($kitData['equipments']);

            $kit = Kit::updateOrCreate(
                ['name' => $kitData['name']],
                $kitData
            );

            $kit->items()->delete();

            foreach ($equipmentNames as $name) {
                $equipment = Equipment::where('name', $name)->first();
                if ($equipment) {
                    $kit->items()->create([
                        'equipment_id' => $equipment->id,
                        'quantity' => 1,
                    ]);
                }
            }
        }
    }
}
