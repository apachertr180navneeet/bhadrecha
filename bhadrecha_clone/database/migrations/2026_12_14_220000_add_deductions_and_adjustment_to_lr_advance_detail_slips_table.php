<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lr_advance_detail_slips', function (Blueprint $table) {
            if (!Schema::hasColumn('lr_advance_detail_slips', 'manual_less_amount')) {
                $table->decimal('manual_less_amount', 12, 2)->nullable()->after('three_bulty_amount');
            }
            if (!Schema::hasColumn('lr_advance_detail_slips', 'total_less_amount')) {
                $table->decimal('total_less_amount', 12, 2)->default(0)->after('manual_less_amount');
            }
        });

        Schema::table('lr_advance_detail_slip_items', function (Blueprint $table) {
            if (!Schema::hasColumn('lr_advance_detail_slip_items', 'item_type')) {
                $table->string('item_type', 20)->default('addition')->after('lr_advance_detail_slip_id');
                $table->index('item_type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('lr_advance_detail_slip_items', function (Blueprint $table) {
            if (Schema::hasColumn('lr_advance_detail_slip_items', 'item_type')) {
                $table->dropIndex(['item_type']);
                $table->dropColumn('item_type');
            }
        });

        Schema::table('lr_advance_detail_slips', function (Blueprint $table) {
            $cols = array_filter(
                ['manual_less_amount', 'total_less_amount'],
                fn ($col) => Schema::hasColumn('lr_advance_detail_slips', $col)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
