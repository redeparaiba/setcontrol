<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CategorySeeder::class,
            SectorSeeder::class,
            SettingSeeder::class,
            UserSeeder::class,
            EquipmentSeeder::class,
            KitSeeder::class,
            ReservationSeeder::class,
            IssueReportSeeder::class,
        ]);
    }
}
