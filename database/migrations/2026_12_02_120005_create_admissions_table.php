<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admissions', function (Blueprint $table): void {
            $table->id();
            $table->string('ip_no', 20);
            $table->string('patient_name', 120);
            $table->enum('gender', ['male', 'female', 'other'])->default('male');
            $table->unsignedTinyInteger('age');
            $table->foreignId('consultant_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('payment_mode_id')->nullable()->constrained()->nullOnDelete();
            $table->text('diagnosis')->nullable();
            $table->string('referral1', 120)->nullable();
            $table->string('referral2', 120)->nullable();
            $table->foreignId('bed_id')->nullable()->constrained()->restrictOnDelete();
            $table->dateTime('admitted_at');

            $table->enum('status', ['in_admission', 'discharge_initiated', 'discharged'])
                ->default('in_admission');

            $table->dateTime('initiated_at')->nullable();
            $table->dateTime('summary_committed_at')->nullable();
            $table->dateTime('summary_completed_at')->nullable();
            $table->dateTime('accounts_cleared_at')->nullable();
            $table->dateTime('pharmacy_cleared_at')->nullable();
            $table->dateTime('discharged_at')->nullable();

            $table->text('remarks')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('discharged_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index('ip_no');
            $table->index('status');
            $table->index(['bed_id', 'status']);
            $table->index('admitted_at');
            $table->index('discharged_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admissions');
    }
};
