<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->string('name', 160);
            $table->string('slug', 160)->unique();
            $table->string('type', 32);
            $table->string('status', 32)->default('pending');
            $table->foreignId('owner_user_id')->constrained('users')->restrictOnDelete();
            $table->string('email', 160)->nullable();
            $table->string('phone', 32)->nullable();
            $table->string('address_line', 255)->nullable();
            $table->string('city', 120)->nullable();
            $table->string('country_code', 2)->default('RW');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->index(['type', 'status']);
            $table->index('owner_user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};