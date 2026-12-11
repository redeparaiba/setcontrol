<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\IssueReport;
use App\Models\Kit;
use App\Models\User;
use Illuminate\Database\Seeder;

class IssueReportSeeder extends Seeder
{
    public function run(): void
    {
        $userComum = User::where('email', 'user@setcon.local')->first();
        $admin = User::where('email', 'admin@setcon.local')->first();

        if (! $userComum || ! $admin) {
            $this->command->warn('Usuários user/admin não encontrados. Execute UserSeeder primeiro.');
            return;
        }

        $equipments = Equipment::limit(10)->get();
        $kits = Kit::limit(3)->get();

        if ($equipments->isEmpty()) {
            $this->command->warn('Nenhum equipamento encontrado. Execute EquipmentSeeder primeiro.');
            return;
        }

        $issues = [
            // ── Ocorrências do Usuário Comum ─────────────────

            // Aberta (recente)
            [
                'user_id' => $userComum->id,
                'reportable_type' => 'equipment',
                'reportable_id' => $equipments[0]->id,
                'title' => 'Lente da câmera com arranhão',
                'description' => 'Identifiquei um arranhão na lente frontal da câmera ao fazer a retirada. O arranhão já estava presente antes do meu uso.',
                'severity' => 'medium',
                'status' => 'open',
                'set_maintenance' => false,
            ],
            // Em análise
            [
                'user_id' => $userComum->id,
                'reportable_type' => 'equipment',
                'reportable_id' => $equipments[4]->id,
                'title' => 'Tripé com perna travando',
                'description' => 'A terceira perna do tripé está travando ao tentar estender. Precisa de lubrificação ou reparo.',
                'severity' => 'low',
                'status' => 'in_analysis',
                'set_maintenance' => false,
                'created_at' => now()->subDays(3),
            ],
            // Em andamento (com manutenção)
            [
                'user_id' => $userComum->id,
                'reportable_type' => 'equipment',
                'reportable_id' => $equipments[5]->id,
                'title' => 'Microfone com chiado intermitente',
                'description' => 'Durante a gravação do podcast, o microfone apresentou chiado intermitente no canal esquerdo. Ocorre a cada 5-10 minutos.',
                'severity' => 'high',
                'status' => 'in_progress',
                'set_maintenance' => true,
                'created_at' => now()->subDays(5),
            ],
            // Resolvida
            [
                'user_id' => $userComum->id,
                'reportable_type' => 'equipment',
                'reportable_id' => $equipments[2]->id,
                'title' => 'GoPro não liga com bateria cheia',
                'description' => 'A câmera GoPro não ligava mesmo com bateria 100% carregada. Tentei diferentes baterias e o problema persistiu.',
                'severity' => 'high',
                'status' => 'resolved',
                'resolution' => 'Conector interno da bateria estava oxidado. Foi realizada limpeza e o equipamento voltou a funcionar normalmente.',
                'set_maintenance' => false,
                'resolved_by' => $admin->id,
                'resolved_at' => now()->subDays(2),
                'created_at' => now()->subDays(7),
            ],
            // Fechada
            [
                'user_id' => $userComum->id,
                'reportable_type' => 'equipment',
                'reportable_id' => $equipments[1]->id,
                'title' => 'Cartão de memória corrompido',
                'description' => 'O cartão SD que acompanha a câmera Canon apresentou erro de leitura durante a gravação. Perdi parte do material.',
                'severity' => 'critical',
                'status' => 'closed',
                'resolution' => 'Cartão substituído por um novo SanDisk Extreme PRO. Arquivos parcialmente recuperados com software especializado.',
                'set_maintenance' => false,
                'resolved_by' => $admin->id,
                'resolved_at' => now()->subDays(10),
                'created_at' => now()->subDays(15),
            ],
            // Ocorrência em Kit
            [
                'user_id' => $userComum->id,
                'reportable_type' => 'kit',
                'reportable_id' => $kits->isNotEmpty() ? $kits[0]->id : $equipments[0]->id,
                'title' => 'Case do kit com zíper quebrado',
                'description' => 'O zíper lateral do case do Kit Entrevista está quebrado, não fecha completamente. Risco de queda dos equipamentos durante transporte.',
                'severity' => 'medium',
                'status' => 'open',
                'set_maintenance' => false,
                'created_at' => now()->subDay(),
            ],

            // ── Ocorrências do Admin ─────────────────────────

            // Aberta (crítica)
            [
                'user_id' => $admin->id,
                'reportable_type' => 'equipment',
                'reportable_id' => $equipments[6] ?? $equipments[0],
                'title' => 'Cabo HDMI com mau contato',
                'description' => 'O cabo HDMI apresenta mau contato intermitente. A imagem fica piscando durante transmissões ao vivo, causando interrupções.',
                'severity' => 'critical',
                'status' => 'open',
                'set_maintenance' => true,
            ],
            // Em andamento
            [
                'user_id' => $admin->id,
                'reportable_type' => 'equipment',
                'reportable_id' => $equipments[7] ?? $equipments[1],
                'title' => 'Monitor Atomos com pixel morto',
                'description' => 'Identificado cluster de pixels mortos no canto inferior direito do monitor de campo. Afeta a visualização de foco.',
                'severity' => 'medium',
                'status' => 'in_progress',
                'set_maintenance' => true,
                'created_at' => now()->subDays(4),
            ],
            // Resolvida
            [
                'user_id' => $admin->id,
                'reportable_type' => 'equipment',
                'reportable_id' => $equipments[8] ?? $equipments[2],
                'title' => 'Gravador Zoom sem reconhecer cartão',
                'description' => 'O gravador Zoom H6 não reconhece cartões SD inseridos no slot 1. Slot 2 funciona normalmente.',
                'severity' => 'high',
                'status' => 'resolved',
                'resolution' => 'Slot 1 estava com poeira acumulada. Realizada limpeza com ar comprimido. Ambos os slots funcionando.',
                'set_maintenance' => false,
                'resolved_by' => $admin->id,
                'resolved_at' => now()->subDays(1),
                'created_at' => now()->subDays(6),
            ],
            // Fechada
            [
                'user_id' => $admin->id,
                'reportable_type' => 'equipment',
                'reportable_id' => $equipments[9] ?? $equipments[3],
                'title' => 'Bateria não segura carga',
                'description' => 'A bateria Sony BP-U60 descarrega em menos de 30 minutos quando deveria durar aproximadamente 2 horas.',
                'severity' => 'high',
                'status' => 'closed',
                'resolution' => 'Bateria já ultrapassou ciclos de vida útil. Descartada e substituída por unidade nova.',
                'set_maintenance' => false,
                'resolved_by' => $admin->id,
                'resolved_at' => now()->subDays(8),
                'created_at' => now()->subDays(20),
            ],
            // Ocorrência em Kit pelo admin
            [
                'user_id' => $admin->id,
                'reportable_type' => 'kit',
                'reportable_id' => $kits->count() > 1 ? $kits[1]->id : ($kits->first()?->id ?? $equipments[0]->id),
                'title' => 'Kit Reportagem com item faltando',
                'description' => 'O Kit Reportagem foi devolvido sem o gravador Zoom H6. Último usuário nega ter recebido o item no kit.',
                'severity' => 'high',
                'status' => 'in_analysis',
                'set_maintenance' => false,
                'created_at' => now()->subDays(2),
            ],
        ];

        foreach ($issues as $data) {
            if (isset($data['reportable_id']) && $data['reportable_id'] instanceof \Illuminate\Database\Eloquent\Model) {
                $data['reportable_id'] = $data['reportable_id']->id;
            }

            IssueReport::create($data);
        }

        $this->command->info('IssueReportSeeder: ' . count($issues) . ' ocorrências criadas.');
    }
}
