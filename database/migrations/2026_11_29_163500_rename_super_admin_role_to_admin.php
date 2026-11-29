<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        $superAdmin = Role::where('name', 'Super Admin')->where('guard_name', 'web')->first();
        if (!$superAdmin) {
            return;
        }

        $existingAdmin = Role::where('name', 'Admin')->where('guard_name', 'web')->first();

        if (!$existingAdmin) {
            $superAdmin->update(['name' => 'Admin']);
        } else {
            // Merge permissions & users from Super Admin into existing Admin role
            $existingAdmin->givePermissionTo($superAdmin->permissions);

            $modelHasRolesTable = config('permission.table_names.model_has_roles', 'model_has_roles');
            $pivotRows = DB::table($modelHasRolesTable)->where('role_id', $superAdmin->id)->get();
            foreach ($pivotRows as $row) {
                $exists = DB::table($modelHasRolesTable)
                    ->where('role_id', $existingAdmin->id)
                    ->where('model_type', $row->model_type)
                    ->where('model_id', $row->model_id)
                    ->exists();
                if (!$exists) {
                    DB::table($modelHasRolesTable)->insert([
                        'role_id' => $existingAdmin->id,
                        'model_type' => $row->model_type,
                        'model_id' => $row->model_id,
                    ]);
                }
            }

            DB::table($modelHasRolesTable)->where('role_id', $superAdmin->id)->delete();
            $superAdmin->delete();
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        $admin = Role::where('name', 'Admin')->where('guard_name', 'web')->first();
        if ($admin && !Role::where('name', 'Super Admin')->where('guard_name', 'web')->exists()) {
            $admin->update(['name' => 'Super Admin']);
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
