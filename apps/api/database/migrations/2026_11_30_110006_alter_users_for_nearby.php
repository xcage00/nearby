<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->uuid('public_id')->nullable()->after('id');
            $table->string('phone', 32)->nullable()->unique()->after('email');
            $table->timestamp('phone_verified_at')->nullable()->after('phone');
            $table->string('status', 32)->default('pending')->after('password');
            $table->timestamp('last_login_at')->nullable()->after('status');
            $table->string('locale', 8)->default('en')->after('last_login_at');
            $table->string('timezone', 64)->default('Africa/Kigali')->after('locale');
        });

        // Backfill public_id for any existing rows (there are none yet, but
        // this makes the migration safe to run against a DB that has data).
        DB::statement('UPDATE users SET public_id = uuidv7() WHERE public_id IS NULL');

        Schema::table('users', function (Blueprint $table) {
            $table->uuid('public_id')->nullable(false)->unique()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'public_id',
                'phone',
                'phone_verified_at',
                'status',
                'last_login_at',
                'locale',
                'timezone',
            ]);
        });
    }
};