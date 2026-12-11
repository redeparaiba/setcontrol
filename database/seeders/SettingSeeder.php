<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'SetCon', 'type' => 'string', 'group_name' => 'general', 'description' => 'Nome do sistema'],
            ['key' => 'site_description', 'value' => 'Gestão de Equipamentos', 'type' => 'string', 'group_name' => 'general', 'description' => 'Descrição do sistema'],
            ['key' => 'contact_email', 'value' => 'contato@setcon.com', 'type' => 'string', 'group_name' => 'general', 'description' => 'E-mail de contato do sistema'],
            ['key' => 'max_login_attempts', 'value' => '5', 'type' => 'integer', 'group_name' => 'security', 'description' => 'Máximo de tentativas de login'],
            ['key' => 'lockout_duration', 'value' => '30', 'type' => 'integer', 'group_name' => 'security', 'description' => 'Duração do bloqueio em minutos'],
            ['key' => 'reservation_advance_days', 'value' => '30', 'type' => 'integer', 'group_name' => 'reservations', 'description' => 'Antecedência máxima para reservas em dias'],
            ['key' => 'reservation_max_duration', 'value' => '72', 'type' => 'integer', 'group_name' => 'reservations', 'description' => 'Duração máxima de reserva em horas'],
            ['key' => 'require_approval_kits', 'value' => '1', 'type' => 'boolean', 'group_name' => 'reservations', 'description' => 'Reservar Kits requer aprovação'],
            ['key' => 'require_approval_itens', 'value' => '1', 'type' => 'boolean', 'group_name' => 'reservations', 'description' => 'Reservar Itens requer aprovação'],
            ['key' => 'email_notifications', 'value' => '1', 'type' => 'boolean', 'group_name' => 'notifications', 'description' => 'Enviar notificações por e-mail'],
            ['key' => 'notify_on_reservation', 'value' => '1', 'type' => 'boolean', 'group_name' => 'notifications', 'description' => 'Notificar ao criar reserva'],
            ['key' => 'notify_on_issue', 'value' => '1', 'type' => 'boolean', 'group_name' => 'notifications', 'description' => 'Notificar ao reportar problema'],
            ['key' => 'mail_provider', 'value' => 'SendGridMail', 'type' => 'string', 'group_name' => 'notifications', 'description' => 'Provedor de e-mail utilizado'],
            ['key' => 'google_oauth_enabled', 'value' => '0', 'type' => 'boolean', 'group_name' => 'security', 'description' => 'Habilitar login com Google OAuth'],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['key' => $setting['key']],
                [
                    'value'       => $setting['value'],
                    'type'        => $setting['type'],
                    'group_name'  => $setting['group_name'],
                    'description' => $setting['description'],
                    'updated_at'  => now(),
                ]
            );
        }
    }
}
