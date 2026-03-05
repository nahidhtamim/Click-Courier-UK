<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->string('driving_licence_front')->nullable();
            $table->string('driving_licence_back')->nullable();
            $table->string('insurance_document')->nullable();
            $table->boolean('is_admin')->default(false);
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->boolean('auto_renew')->default(false);
            $table->string('stripe_customer_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone', 'driving_licence_front', 'driving_licence_back',
                'insurance_document', 'is_admin', 'status', 'auto_renew',
                'stripe_customer_id',
            ]);
        });
    }
};
