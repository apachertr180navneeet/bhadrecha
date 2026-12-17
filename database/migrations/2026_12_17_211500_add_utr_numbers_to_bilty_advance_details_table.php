<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bilty_advance_details', function (Blueprint $table) {
            if (!Schema::hasColumn('bilty_advance_details', 'utr_numbers')) {
                $table->json('utr_numbers')->nullable()->after('utr_number');
            }
        });

        // Backfill existing single utr_number values into utr_numbers JSON array
        DB::table('bilty_advance_details')
            ->whereNotNull('utr_number')
            ->where('utr_number', '!=', '')
            ->whereNull('utr_numbers')
            ->orderBy('id')
            ->chunkById(200, function ($rows) {
                foreach ($rows as $row) {
                    $parts = array_values(array_filter(array_map('trim', explode(',', (string) $row->utr_number))));
                    if (!empty($parts)) {
                        DB::table('bilty_advance_details')
                            ->where('id', $row->id)
                            ->update(['utr_numbers' => json_encode(array_slice($parts, 0, 4))]);
                    }
                }
            });
    }

    public function down(): void
    {
        Schema::table('bilty_advance_details', function (Blueprint $table) {
            if (Schema::hasColumn('bilty_advance_details', 'utr_numbers')) {
                $table->dropColumn('utr_numbers');
            }
        });
    }
};
