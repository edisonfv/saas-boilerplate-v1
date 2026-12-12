<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Add-ons cancelled for the end of the period keep working until
     * `ends_at`; `deactivated_at` records when the module's permissions were
     * finally withdrawn from the tenant (see EndCancelledAddons).
     */
    public function up(): void
    {
        Schema::table('subscription_modules', function (Blueprint $table) {
            $table->timestamp('deactivated_at')->nullable()->after('ends_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscription_modules', function (Blueprint $table) {
            $table->dropColumn('deactivated_at');
        });
    }
};
