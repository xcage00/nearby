<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->string('name', 160);
            $table->string('slug', 200)->unique();
            $table->string('category', 40);
            $table->string('status', 32)->default('draft');
            $table->text('description');
            $table->string('address_line', 255);
            $table->string('city', 120);
            $table->string('region', 120)->nullable();
            $table->string('country_code', 2)->default('RW');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('contact_email', 160)->nullable();
            $table->string('contact_phone', 32)->nullable();
            $table->text('house_rules')->nullable();
            $table->text('check_in_info')->nullable();
            $table->text('check_out_info')->nullable();
            $table->string('cancellation_policy', 40)->default('moderate');
            $table->unsignedSmallInteger('min_stay_nights')->default(1);
            $table->unsignedSmallInteger('max_stay_nights')->nullable();
            $table->unsignedSmallInteger('max_guests_per_unit')->default(2);
            $table->unsignedInteger('base_price_rwf');
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'city']);
            $table->index(['status', 'category']);
            $table->index('organization_id');
            $table->index('base_price_rwf');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
