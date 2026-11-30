<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('role_name', 32);
            $table->string('permission_name', 64);
            $table->timestamps();
            $table->unique(['role_name', 'permission_name']);
            $table->index('role_name');
            $table->index('permission_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
    }
};