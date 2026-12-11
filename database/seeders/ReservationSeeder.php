<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\Kit;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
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

        $reservations = [
            // ── Reservas do Usuário Comum ────────────────────

            // Concluída (semana passada)
            [
                'user_id' => $userComum->id,
                'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
                'reservable_id' => $equipments[0]->id,
                'purpose' => 'Gravação de matéria sobre meio ambiente',
                'department' => 'Jornalismo',
                'start_date' => now()->subDays(10),
                'end_date' => now()->subDays(8),
                'status' => 'completed',
                'notes' => 'Equipamento devolvido em perfeito estado.',
                'confirmed_at' => now()->subDays(11),
                'checkout_at' => now()->subDays(10),
                'returned_at' => now()->subDays(8),
            ],
            // Concluída (mais antiga)
            [
                'user_id' => $userComum->id,
                'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
                'reservable_id' => $equipments[2]->id,
                'purpose' => 'Cobertura de evento universitário',
                'department' => 'Comunicação',
                'start_date' => now()->subDays(20),
                'end_date' => now()->subDays(18),
                'status' => 'completed',
                'confirmed_at' => now()->subDays(21),
                'checkout_at' => now()->subDays(20),
                'returned_at' => now()->subDays(18),
            ],
            // Confirmada (próxima semana)
            [
                'user_id' => $userComum->id,
                'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
                'reservable_id' => $equipments[1]->id,
                'purpose' => 'Sessão fotográfica para revista interna',
                'department' => 'Marketing',
                'start_date' => now()->addDays(3),
                'end_date' => now()->addDays(5),
                'status' => 'confirmed',
                'confirmed_at' => now()->subDay(),
            ],
            // Pendente (aguardando aprovação)
            [
                'user_id' => $userComum->id,
                'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
                'reservable_id' => $equipments[5]->id,
                'purpose' => 'Gravação de podcast sobre tecnologia',
                'department' => 'TI',
                'start_date' => now()->addDays(7),
                'end_date' => now()->addDays(8),
                'status' => 'pending',
            ],
            // Cancelada
            [
                'user_id' => $userComum->id,
                'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
                'reservable_id' => $equipments[3]->id,
                'purpose' => 'Filmagem de documentário interno',
                'department' => 'Audiovisual',
                'start_date' => now()->subDays(5),
                'end_date' => now()->subDays(3),
                'status' => 'cancelled',
                'cancellation_reason' => 'Evento cancelado devido à chuva.',
                'cancelled_at' => now()->subDays(6),
                'cancelled_by' => $userComum->id,
            ],
            // Em uso (retirado hoje)
            [
                'user_id' => $userComum->id,
                'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
                'reservable_id' => $equipments[4]->id,
                'purpose' => 'Transmissão ao vivo do seminário',
                'department' => 'Eventos',
                'start_date' => now(),
                'end_date' => now()->addDays(2),
                'status' => 'in_use',
                'confirmed_at' => now()->subDays(2),
                'checkout_at' => now(),
            ],

            // ── Reservas do Kit pelo Usuário Comum ───────────

            // Kit confirmado
            [
                'user_id' => $userComum->id,
                'reservable_type' => Reservation::RESERVABLE_KIT,
                'reservable_id' => $kits->isNotEmpty() ? $kits[0]->id : $equipments[0]->id,
                'purpose' => 'Entrevista com reitor para canal institucional',
                'department' => 'Comunicação',
                'start_date' => now()->addDays(5),
                'end_date' => now()->addDays(6),
                'status' => 'confirmed',
                'confirmed_at' => now(),
            ],

            // ── Reservas do Admin ────────────────────────────

            // Concluída
            [
                'user_id' => $admin->id,
                'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
                'reservable_id' => $equipments[6] ?? $equipments[0],
                'purpose' => 'Treinamento de equipe sobre novos equipamentos',
                'department' => 'Administração',
                'start_date' => now()->subDays(15),
                'end_date' => now()->subDays(14),
                'status' => 'completed',
                'confirmed_at' => now()->subDays(16),
                'checkout_at' => now()->subDays(15),
                'returned_at' => now()->subDays(14),
            ],
            // Confirmada
            [
                'user_id' => $admin->id,
                'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
                'reservable_id' => $equipments[7] ?? $equipments[1],
                'purpose' => 'Gravação de vídeo institucional',
                'department' => 'Diretoria',
                'start_date' => now()->addDays(2),
                'end_date' => now()->addDays(4),
                'status' => 'confirmed',
                'confirmed_at' => now(),
            ],
            // Pendente
            [
                'user_id' => $admin->id,
                'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
                'reservable_id' => $equipments[8] ?? $equipments[2],
                'purpose' => 'Registro fotográfico de obra no campus',
                'department' => 'Infraestrutura',
                'start_date' => now()->addDays(10),
                'end_date' => now()->addDays(12),
                'status' => 'pending',
            ],
            // Em uso
            [
                'user_id' => $admin->id,
                'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
                'reservable_id' => $equipments[9] ?? $equipments[3],
                'purpose' => 'Cobertura da semana acadêmica',
                'department' => 'Eventos',
                'start_date' => now()->subDay(),
                'end_date' => now()->addDays(3),
                'status' => 'in_use',
                'confirmed_at' => now()->subDays(3),
                'checkout_at' => now()->subDay(),
            ],
            // Cancelada pelo admin
            [
                'user_id' => $admin->id,
                'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
                'reservable_id' => $equipments[3]->id,
                'purpose' => 'Sessão de fotos para site novo',
                'department' => 'TI',
                'start_date' => now()->subDays(3),
                'end_date' => now()->subDays(1),
                'status' => 'cancelled',
                'cancellation_reason' => 'Reagendado para o próximo mês.',
                'cancelled_at' => now()->subDays(4),
                'cancelled_by' => $admin->id,
            ],

            // Kit em uso pelo admin
            [
                'user_id' => $admin->id,
                'reservable_type' => Reservation::RESERVABLE_KIT,
                'reservable_id' => $kits->count() > 1 ? $kits[1]->id : ($kits->first()?->id ?? $equipments[0]->id),
                'purpose' => 'Reportagem externa sobre projeto social',
                'department' => 'Jornalismo',
                'start_date' => now(),
                'end_date' => now()->addDays(2),
                'status' => 'in_use',
                'confirmed_at' => now()->subDays(2),
                'checkout_at' => now(),
            ],
        ];

        foreach ($reservations as $data) {
            // Garante que reservable_id seja inteiro (caso tenha recebido model)
            if ($data['reservable_id'] instanceof \Illuminate\Database\Eloquent\Model) {
                $data['reservable_id'] = $data['reservable_id']->id;
            }

            Reservation::create($data);
        }

        $this->command->info('ReservationSeeder: ' . count($reservations) . ' reservas criadas.');

        // Sincroniza o status de todos os kits com base nas reservas recém-criadas,
        // garantindo estado consistente (ex.: Kit com in_use → status in_use; confirmed → reserved).
        $service = app(\App\Services\ReservationService::class);
        Kit::all()->each(fn ($kit) => $service->syncReservableStatusFromActiveReservations($kit));

        $this->command->info('ReservationSeeder: status dos kits sincronizado.');
    }
}
