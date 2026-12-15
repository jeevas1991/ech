<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Patient identity / contact / address fields captured at admission.
 *
 * All columns are nullable so the 87 imported legacy rows stay valid; the
 * admission form enforces the mandatory ones at validation time instead.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admissions', function (Blueprint $table): void {
            $table->string('huid', 20)->nullable()->unique()->after('ip_no');
            $table->string('salutation', 10)->nullable()->after('huid');
            $table->string('mobile', 15)->nullable()->after('salutation');
            $table->string('alternate_mobile', 15)->nullable()->after('mobile');
            $table->string('whatsapp', 15)->nullable()->after('alternate_mobile');
            $table->string('email', 150)->nullable()->after('whatsapp');
            $table->string('aadhar', 12)->nullable()->after('email');
            $table->string('nationality', 60)->nullable()->after('aadhar');
            $table->date('dob')->nullable()->after('nationality');
            $table->string('department', 60)->nullable()->after('dob');
            $table->string('marital_status', 20)->nullable()->after('department');
            $table->text('address')->nullable()->after('marital_status');
            $table->string('city', 60)->nullable()->after('address');
            $table->string('state', 60)->nullable()->after('city');
            $table->string('pincode', 10)->nullable()->after('state');
            $table->string('country', 60)->nullable()->default('India')->after('pincode');

            $table->index('mobile');
        });
    }

    public function down(): void
    {
        Schema::table('admissions', function (Blueprint $table): void {
            $table->dropIndex(['mobile']);
            $table->dropUnique(['huid']);
            $table->dropColumn([
                'huid', 'salutation', 'mobile', 'alternate_mobile', 'whatsapp', 'email',
                'aadhar', 'nationality', 'dob', 'department', 'marital_status',
                'address', 'city', 'state', 'pincode', 'country',
            ]);
        });
    }
};
