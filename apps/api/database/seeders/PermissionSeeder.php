<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PermissionName;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $rows = [];
        foreach (PermissionName::cases() as $permission) {
            $rows[] = [
                'name' => $permission->value,
                'description' => $permission->name,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('permissions')->upsert(
            $rows,
            ['name'],
            ['description', 'updated_at']
        );
    }
}