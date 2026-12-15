<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->foreignId('hospital_id')->default(1)->after('id')->constrained()->restrictOnDelete();
        });

        DB::table('users')->whereNull('hospital_id')->update(['hospital_id' => 1]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('hospital_id');
        });
    }
};
