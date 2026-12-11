<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $existing = DB::table('settings')->where('key', 'require_approval')->first();
        $currentValue = $existing?->value ?? '0';

        $now = now();

        DB::table('settings')->upsert([
            [
                'key'        => 'require_approval_kits',
                'value'      => $currentValue,
                'type'       => 'boolean',
                'group_name' => 'reservations',
                'description' => 'Reservar Kits requer aprovação',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key'        => 'require_approval_itens',
                'value'      => $currentValue,
                'type'       => 'boolean',
                'group_name' => 'reservations',
                'description' => 'Reservar Itens requer aprovação',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['key'], ['value', 'type', 'group_name', 'description', 'updated_at']);

        DB::table('settings')->where('key', 'require_approval')->delete();
    }

    public function down(): void
    {
        $kitsRow = DB::table('settings')->where('key', 'require_approval_kits')->first();
        $currentValue = $kitsRow?->value ?? '0';

        $now = now();

        DB::table('settings')->upsert([
            [
                'key'        => 'require_approval',
                'value'      => $currentValue,
                'type'       => 'boolean',
                'group_name' => 'reservations',
                'description' => 'Reservas requerem aprovação',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['key'], ['value', 'type', 'group_name', 'description', 'updated_at']);

        DB::table('settings')->whereIn('key', ['require_approval_kits', 'require_approval_itens'])->delete();
    }
};
