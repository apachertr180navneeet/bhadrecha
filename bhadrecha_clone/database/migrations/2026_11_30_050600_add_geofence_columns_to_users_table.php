<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'allowed_latitude')) {
                $table->decimal('allowed_latitude', 10, 7)->nullable()->after('allow_tablet_login');
            }
            if (!Schema::hasColumn('users', 'allowed_longitude')) {
                $table->decimal('allowed_longitude', 10, 7)->nullable()->after('allowed_latitude');
            }
            if (!Schema::hasColumn('users', 'allowed_radius_meters')) {
                $table->unsignedInteger('allowed_radius_meters')->nullable()->after('allowed_longitude');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = array_filter([
                Schema::hasColumn('users', 'allowed_latitude') ? 'allowed_latitude' : null,
                Schema::hasColumn('users', 'allowed_longitude') ? 'allowed_longitude' : null,
                Schema::hasColumn('users', 'allowed_radius_meters') ? 'allowed_radius_meters' : null,
            ]);
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
