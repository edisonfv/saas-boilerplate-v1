<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One-time tokens of stancl/tenancy's UserImpersonation feature
     * (Stancl\Tenancy\Database\Models\ImpersonationToken), plus who issued
     * them so the tenant session can show "staff X is acting as Y".
     */
    public function up(): void
    {
        Schema::create('tenant_user_impersonation_tokens', function (Blueprint $table) {
            $table->string('token', 128)->primary();
            $table->string('tenant_id');
            $table->string('user_id');
            $table->string('auth_guard');
            $table->string('redirect_url');
            $table->foreignUuid('impersonator_id')->nullable()->constrained('central_users')->nullOnDelete();
            $table->string('impersonator_name')->nullable();
            $table->string('return_url')->nullable();
            $table->timestamp('created_at');

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenant_user_impersonation_tokens');
    }
};
