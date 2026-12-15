<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marketing_people', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('mobile', 15)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('whatsapp', 15)->nullable();
            $table->text('address')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketing_people');
    }
};
