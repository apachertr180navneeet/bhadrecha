<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'allow_desktop_login')) {
                $table->boolean('allow_desktop_login')->default(true)->after('device_limit_updated_at');
            }
            if (!Schema::hasColumn('users', 'allow_mobile_login')) {
                $table->boolean('allow_mobile_login')->default(true)->after('allow_desktop_login');
            }
            if (!Schema::hasColumn('users', 'allow_tablet_login')) {
                $table->boolean('allow_tablet_login')->default(true)->after('allow_mobile_login');
            }
        });

        Schema::table('user_devices', function (Blueprint $table) {
            if (!Schema::hasColumn('user_devices', 'device_id')) {
                $table->string('device_id', 100)->nullable()->index()->after('device_token');
            }
            if (!Schema::hasColumn('user_devices', 'device_type')) {
                $table->string('device_type', 20)->default('desktop')->index()->after('device_name');
            }
            if (!Schema::hasColumn('user_devices', 'os')) {
                $table->string('os', 60)->nullable()->after('device_type');
            }
            if (!Schema::hasColumn('user_devices', 'browser')) {
                $table->string('browser', 60)->nullable()->after('os');
            }
            if (!Schema::hasColumn('user_devices', 'browser_version')) {
                $table->string('browser_version', 40)->nullable()->after('browser');
            }
            if (!Schema::hasColumn('user_devices', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('ip_address');
            }
            if (!Schema::hasColumn('user_devices', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
            if (!Schema::hasColumn('user_devices', 'city')) {
                $table->string('city', 100)->nullable()->after('longitude');
            }
            if (!Schema::hasColumn('user_devices', 'state')) {
                $table->string('state', 100)->nullable()->after('city');
            }
            if (!Schema::hasColumn('user_devices', 'country')) {
                $table->string('country', 100)->nullable()->after('state');
            }
            if (!Schema::hasColumn('user_devices', 'location_source')) {
                $table->string('location_source', 20)->nullable()->after('country');
            }
        });

        if (!Schema::hasTable('user_login_histories')) {
            Schema::create('user_login_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->string('session_id', 191)->nullable()->index();
                $table->string('device_id', 100)->nullable()->index();
                $table->string('device_name', 150)->nullable();
                $table->string('device_type', 20)->default('desktop')->index();
                $table->string('os', 60)->nullable();
                $table->string('browser', 60)->nullable();
                $table->string('browser_version', 40)->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->string('city', 100)->nullable();
                $table->string('state', 100)->nullable();
                $table->string('country', 100)->nullable();
                $table->string('location_source', 20)->nullable();
                $table->string('login_status', 30)->default('success')->index();
                $table->string('blocked_reason', 255)->nullable();
                $table->timestamp('logged_in_at')->nullable()->index();
                $table->timestamp('logged_out_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_login_histories');

        Schema::table('user_devices', function (Blueprint $table) {
            $columns = array_filter([
                Schema::hasColumn('user_devices', 'device_id') ? 'device_id' : null,
                Schema::hasColumn('user_devices', 'device_type') ? 'device_type' : null,
                Schema::hasColumn('user_devices', 'os') ? 'os' : null,
                Schema::hasColumn('user_devices', 'browser') ? 'browser' : null,
                Schema::hasColumn('user_devices', 'browser_version') ? 'browser_version' : null,
                Schema::hasColumn('user_devices', 'latitude') ? 'latitude' : null,
                Schema::hasColumn('user_devices', 'longitude') ? 'longitude' : null,
                Schema::hasColumn('user_devices', 'city') ? 'city' : null,
                Schema::hasColumn('user_devices', 'state') ? 'state' : null,
                Schema::hasColumn('user_devices', 'country') ? 'country' : null,
                Schema::hasColumn('user_devices', 'location_source') ? 'location_source' : null,
            ]);
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });

        Schema::table('users', function (Blueprint $table) {
            $columns = array_filter([
                Schema::hasColumn('users', 'allow_desktop_login') ? 'allow_desktop_login' : null,
                Schema::hasColumn('users', 'allow_mobile_login') ? 'allow_mobile_login' : null,
                Schema::hasColumn('users', 'allow_tablet_login') ? 'allow_tablet_login' : null,
            ]);
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
