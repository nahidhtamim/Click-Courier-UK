<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 2FA + document verification fields on users
        Schema::table('users', function (Blueprint $table) {
            $table->text('two_factor_secret')->nullable();
            $table->timestamp('two_factor_confirmed_at')->nullable();
            $table->boolean('documents_verified')->default(false);
            $table->timestamp('documents_verified_at')->nullable();
        });

        // Subscription snapshot fields (preserve plan data at time of purchase)
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->string('plan_name_snapshot')->nullable();
            $table->decimal('plan_price_snapshot', 10, 2)->nullable();
            $table->decimal('plan_commission_snapshot', 5, 2)->nullable();
            $table->integer('plan_duration_snapshot')->nullable();
        });

        // Add stripe_product_id to plans for Stripe sync
        Schema::table('plans', function (Blueprint $table) {
            $table->string('stripe_product_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['two_factor_secret', 'two_factor_confirmed_at', 'documents_verified', 'documents_verified_at']);
        });

        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn(['plan_name_snapshot', 'plan_price_snapshot', 'plan_commission_snapshot', 'plan_duration_snapshot']);
        });

        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn('stripe_product_id');
        });
    }
};
