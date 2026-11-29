<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bulties', function (Blueprint $table) {
            if (!Schema::hasColumn('bulties', 'distance_km')) {
                $table->decimal('distance_km', 8, 2)->nullable()->after('to_city');
            }
            if (!Schema::hasColumn('bulties', 'travel_time')) {
                $table->string('travel_time', 100)->nullable()->after('distance_km');
            }
            if (!Schema::hasColumn('bulties', 'travel_time_minutes')) {
                $table->integer('travel_time_minutes')->nullable()->after('travel_time');
            }
        });

        Schema::table('cities', function (Blueprint $table) {
            if (!Schema::hasColumn('cities', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('state');
            }
            if (!Schema::hasColumn('cities', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bulties', function (Blueprint $table) {
            $cols = array_filter(['distance_km', 'travel_time', 'travel_time_minutes'], fn($c) => Schema::hasColumn('bulties', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('cities', function (Blueprint $table) {
            $cols = array_filter(['latitude', 'longitude'], fn($c) => Schema::hasColumn('cities', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
