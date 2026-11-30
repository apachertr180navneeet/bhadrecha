<?php

namespace App\Console\Commands;

use App\Models\UserDevice;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LogoutAllDevicesMidnight extends Command
{
    protected $signature = 'devices:midnight-logout';

    protected $description = 'Logout all active user devices at midnight (12:00 AM)';

    public function handle(): int
    {
        $deletedDevices = UserDevice::query()->delete();

        if (config('session.driver') === 'database' && Schema::hasTable(config('session.table', 'sessions'))) {
            DB::table(config('session.table', 'sessions'))->delete();
        }

        $this->info("Logged out {$deletedDevices} active device(s) at midnight.");

        return self::SUCCESS;
    }
}
