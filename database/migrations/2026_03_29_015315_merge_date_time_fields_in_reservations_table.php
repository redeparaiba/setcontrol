<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            DB::statement("
                UPDATE reservations
                SET start_date = DATE(start_date) || ' ' || COALESCE(start_time, '00:00:00')
            ");

            DB::statement("
                UPDATE reservations
                SET end_date = DATE(end_date) || ' ' || COALESCE(end_time, '23:59:00')
            ");
        } else {
            DB::statement("
                UPDATE reservations
                SET start_date = CONCAT(DATE(start_date), ' ', COALESCE(start_time, '00:00:00'))
            ");

            DB::statement("
                UPDATE reservations
                SET end_date = CONCAT(DATE(end_date), ' ', COALESCE(end_time, '23:59:00'))
            ");
        }

        Schema::table('reservations', function (Blueprint $table) {
            $table->dateTime('start_date')->change();
            $table->dateTime('end_date')->change();
        });

        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['start_time', 'end_time']);
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->time('start_time')->nullable()->after('end_date');
            $table->time('end_time')->nullable()->after('start_time');
        });

        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            DB::statement("
                UPDATE reservations
                SET start_time = TIME(start_date),
                    end_time = TIME(end_date)
            ");
        } else {
            DB::statement("
                UPDATE reservations
                SET start_time = TIME(start_date),
                    end_time = TIME(end_date)
            ");
        }

        Schema::table('reservations', function (Blueprint $table) {
            $table->date('start_date')->change();
            $table->date('end_date')->change();
        });
    }
};
