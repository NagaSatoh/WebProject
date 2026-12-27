<?php

namespace Modules\Documents\Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

final class SourcePermissionSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['access Documents', 'documents.sources.manage'] as $name) {
            Permission::firstOrCreate(['name'=>$name, 'guard_name'=>'web']);
        }
    }
}
