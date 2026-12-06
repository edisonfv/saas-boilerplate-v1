<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('addon_purchases', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('subscription_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('module_id')->constrained()->restrictOnDelete();
            // Price frozen when the add-on was requested, for the subscription's cycle.
            $table->string('billing_period');
            $table->decimal('unit_price', 10, 2);
            $table->string('currency', 3);
            $table->string('status');
            // A tenant user (id from the tenant database) or central staff.
            $table->string('requested_by_type')->nullable();
            $table->string('requested_by_id')->nullable();
            $table->string('requested_by_name')->nullable();
            $table->foreignUuid('decided_by')->nullable()->constrained('central_users')->nullOnDelete();
            $table->timestamp('decided_at')->nullable();
            $table->text('note')->nullable();
            $table->foreignUuid('subscription_module_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->index(['subscription_id', 'status']);
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addon_purchases');
    }
};
