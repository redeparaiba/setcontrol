<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Backfill: garante que toda reserva do tipo "equipment" tenha pelo menos
 * um registro em reservation_items.
 *
 * Reservas criadas antes da feature de múltiplos itens (Phase 2) usavam
 * apenas reservable_id/reservable_type para referenciar o equipamento —
 * sem registros em reservation_items. Esta migration cria o item ausente
 * com quantity = 1 para manter a consistência dos dados.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Busca todas as reservas de equipamento sem itens registrados
        $orphans = DB::table('reservations as r')
            ->select('r.id as reservation_id', 'r.reservable_id as equipment_id')
            ->where('r.reservable_type', 'equipment')
            ->whereNull('r.deleted_at')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('reservation_items')
                    ->whereColumn('reservation_items.reservation_id', 'r.id');
            })
            ->get();

        if ($orphans->isEmpty()) {
            return;
        }

        $now = now();

        $rows = $orphans->map(fn ($row) => [
            'reservation_id'   => $row->reservation_id,
            'equipment_id'     => $row->equipment_id,
            'quantity'         => 1,
            'selected_options' => null,
            'notes'            => null,
            'created_at'       => $now,
            'updated_at'       => $now,
        ])->all();

        // Insere em lotes de 200 para não sobrecarregar em bases grandes
        foreach (array_chunk($rows, 200) as $chunk) {
            DB::table('reservation_items')->insert($chunk);
        }
    }

    public function down(): void
    {
        // Remove apenas os itens que são de reservas de equipamento
        // com exatamente 1 item (os criados por este backfill),
        // para não apagar itens criados manualmente após a migration.
        DB::table('reservation_items')
            ->whereIn('reservation_id', function ($query) {
                $query->select('id')
                    ->from('reservations')
                    ->where('reservable_type', 'equipment')
                    ->whereNull('deleted_at');
            })
            ->whereRaw('(SELECT COUNT(*) FROM reservation_items ri2 WHERE ri2.reservation_id = reservation_items.reservation_id) = 1')
            ->delete();
    }
};
