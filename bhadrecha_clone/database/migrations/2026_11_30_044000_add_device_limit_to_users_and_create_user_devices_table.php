<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'device_limit')) {
                $table->unsignedInteger('device_limit')->nullable()->after('two_factor_enabled_by');
            }
            if (!Schema::hasColumn('users', 'device_limit_updated_by')) {
                $table->unsignedBigInteger('device_limit_updated_by')->nullable()->after('device_limit');
            }
            if (!Schema::hasColumn('users', 'device_limit_updated_at')) {
                $table->timestamp('device_limit_updated_at')->nullable()->after('device_limit_updated_by');
            }
        });

        if (!Schema::hasTable('user_devices')) {
            Schema::create('user_devices', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->string('session_id', 191)->index();
                $table->string('device_token', 100)->nullable()->index();
                $table->string('device_name', 150)->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->timestamp('logged_in_at')->nullable();
                $table->timestamp('last_active_at')->nullable()->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_devices');

        Schema::table('users', function (Blueprint $table) {
            $columns = array_filter([
                Schema::hasColumn('users', 'device_limit') ? 'device_limit' : null,
                Schema::hasColumn('users', 'device_limit_updated_by') ? 'device_limit_updated_by' : null,
                Schema::hasColumn('users', 'device_limit_updated_at') ? 'device_limit_updated_at' : null,
            ]);
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
