<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('tenant_code')->unique();
            $table->enum('isolation_strategy', ['shared', 'separate'])->default('shared');
            $table->string('database_name')->nullable();
            $table->string('database_host')->nullable();
            $table->string('database_username')->nullable();
            $table->string('database_password')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
