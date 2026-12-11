<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $cameras = Category::where('name', 'Câmeras')->first();
        $tripes = Category::where('name', 'Tripés')->first();
        $audio = Category::where('name', 'Áudio')->first();
        $iluminacao = Category::where('name', 'Iluminação')->first();
        $acessorios = Category::where('name', 'Acessórios')->first();
        $transmissao = Category::where('name', 'Transmissão')->first();
        $baterias = Category::where('name', 'Baterias')->first();

        $equipments = [
            [
                'name' => 'Câmera Sony PXW-Z90',
                'description' => 'Câmera de vídeo profissional',
                'category_id' => $cameras?->id,
                'brand' => 'Sony',
                'model' => 'PXW-Z90',
                'status' => 'available',
                'quantity' => 1,
            ],
            [
                'name' => 'Câmera Canon EOS R5',
                'description' => 'Câmera mirrorless',
                'category_id' => $cameras?->id,
                'brand' => 'Canon',
                'model' => 'EOS R5',
                'status' => 'available',
                'quantity' => 1,
            ],
            [
                'name' => 'Câmera GoPro Hero 12',
                'description' => 'Câmera de ação',
                'category_id' => $cameras?->id,
                'brand' => 'GoPro',
                'model' => 'Hero 12',
                'status' => 'available',
                'quantity' => 1,
            ],
            [
                'name' => 'Tripé Manfrotto 504X',
                'description' => 'Tripé profissional para câmera',
                'category_id' => $tripes?->id,
                'brand' => 'Manfrotto',
                'model' => '504X',
                'status' => 'available',
                'quantity' => 1,
            ],
            [
                'name' => 'Tripé Joby GorillaPod 5K',
                'description' => 'Tripé flexível',
                'category_id' => $tripes?->id,
                'brand' => 'Joby',
                'model' => 'GorillaPod 5K',
                'status' => 'available',
                'quantity' => 1,
            ],
            [
                'name' => 'Microfone Rode NTG4+',
                'description' => 'Microfone direcional shotgun',
                'category_id' => $audio?->id,
                'brand' => 'Rode',
                'model' => 'NTG4+',
                'status' => 'available',
                'quantity' => 1,
            ],
            [
                'name' => 'Microfone Sennheiser EW 100',
                'description' => 'Sistema sem fio de lapela',
                'category_id' => $audio?->id,
                'brand' => 'Sennheiser',
                'model' => 'EW 100',
                'status' => 'available',
                'quantity' => 1,
            ],
            [
                'name' => 'Microfone Shure SM7B',
                'description' => 'Microfone dinâmico de estúdio',
                'category_id' => $audio?->id,
                'brand' => 'Shure',
                'model' => 'SM7B',
                'status' => 'available',
                'quantity' => 1,
            ],
            [
                'name' => 'Gravador Zoom H6',
                'description' => 'Gravador portátil de áudio',
                'category_id' => $audio?->id,
                'brand' => 'Zoom',
                'model' => 'H6',
                'status' => 'available',
                'quantity' => 1,
            ],
            [
                'name' => 'Iluminação Aputure 300D II',
                'description' => 'LED profissional',
                'category_id' => $iluminacao?->id,
                'brand' => 'Aputure',
                'model' => '300D II',
                'status' => 'available',
                'quantity' => 1,
            ],
            [
                'name' => 'Iluminação Godox SL-60W',
                'description' => 'Luz LED contínua',
                'category_id' => $iluminacao?->id,
                'brand' => 'Godox',
                'model' => 'SL-60W',
                'status' => 'available',
                'quantity' => 1,
            ],
            [
                'name' => 'Refletor Circular 5 em 1',
                'description' => 'Refletor fotográfico',
                'category_id' => $iluminacao?->id,
                'brand' => 'Genérico',
                'model' => '5 em 1',
                'status' => 'available',
                'quantity' => 1,
            ],
            [
                'name' => 'Cabo HDMI 4K 5m',
                'description' => 'Cabo de vídeo HDMI',
                'category_id' => $acessorios?->id,
                'brand' => 'Genérico',
                'model' => 'HDMI 4K 5m',
                'status' => 'available',
                'quantity' => 1,
                'is_consumable' => true,
            ],
            [
                'name' => 'Cabo XLR Balanceado 10m',
                'description' => 'Cabo de áudio profissional',
                'category_id' => $acessorios?->id,
                'brand' => 'Genérico',
                'model' => 'XLR 10m',
                'status' => 'available',
                'quantity' => 1,
                'is_consumable' => true,
            ],
            [
                'name' => 'Estabilizador DJI RS 3',
                'description' => 'Gimbal para câmera',
                'category_id' => $acessorios?->id,
                'brand' => 'DJI',
                'model' => 'RS 3',
                'status' => 'available',
                'quantity' => 1,
            ],
            [
                'name' => 'Drone DJI Mini 3 Pro',
                'description' => 'Drone compacto',
                'category_id' => $cameras?->id,
                'brand' => 'DJI',
                'model' => 'Mini 3 Pro',
                'status' => 'available',
                'quantity' => 1,
            ],
            [
                'name' => 'Monitor de Campo Atomos Ninja',
                'description' => 'Monitor externo 4K',
                'category_id' => $transmissao?->id,
                'brand' => 'Atomos',
                'model' => 'Ninja V',
                'status' => 'available',
                'quantity' => 1,
            ],
            [
                'name' => 'Mesa de Corte Blackmagic ATEM Mini',
                'description' => 'Switcher de vídeo ao vivo',
                'category_id' => $transmissao?->id,
                'brand' => 'Blackmagic',
                'model' => 'ATEM Mini',
                'status' => 'available',
                'quantity' => 1,
            ],
            [
                'name' => 'Cartão SD SanDisk 256GB',
                'description' => 'Cartão de memória',
                'category_id' => $acessorios?->id,
                'brand' => 'SanDisk',
                'model' => 'Extreme PRO 256GB',
                'status' => 'available',
                'quantity' => 1,
                'is_consumable' => true,
            ],
            [
                'name' => 'Bateria Extra Sony BP-U60',
                'description' => 'Bateria recarregável',
                'category_id' => $baterias?->id,
                'brand' => 'Sony',
                'model' => 'BP-U60',
                'status' => 'available',
                'quantity' => 1,
                'is_consumable' => true,
            ],
            [
                'name' => 'Lente Canon 24-70mm f/2.8',
                'description' => 'Lente zoom profissional',
                'category_id' => $acessorios?->id,
                'brand' => 'Canon',
                'model' => 'RF 24-70mm f/2.8L',
                'status' => 'available',
                'quantity' => 1,
            ],
            [
                'name' => 'Lente Canon 50mm f/1.4',
                'description' => 'Lente fixa prime',
                'category_id' => $acessorios?->id,
                'brand' => 'Canon',
                'model' => 'RF 50mm f/1.4L',
                'status' => 'available',
                'quantity' => 1,
            ],
        ];

        foreach ($equipments as $equipment) {
            Equipment::updateOrCreate(
                ['name' => $equipment['name']],
                $equipment
            );
        }
    }
}
