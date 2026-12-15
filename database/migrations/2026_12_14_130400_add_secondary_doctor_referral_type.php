<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE referrals MODIFY COLUMN type ENUM('self', 'doctor', 'secondary_doctor', 'marketing', 'staff', 'ambulance', 'outside_doctor') NOT NULL");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::table('referrals')->where('type', 'secondary_doctor')->update(['type' => 'doctor']);

        DB::statement("ALTER TABLE referrals MODIFY COLUMN type ENUM('self', 'doctor', 'marketing', 'staff', 'ambulance', 'outside_doctor') NOT NULL");
    }
};
