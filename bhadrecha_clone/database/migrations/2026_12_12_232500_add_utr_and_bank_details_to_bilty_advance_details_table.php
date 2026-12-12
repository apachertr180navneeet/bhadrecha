<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bilty_advance_details', function (Blueprint $table) {
            if (!Schema::hasColumn('bilty_advance_details', 'utr_number')) {
                $table->string('utr_number', 100)->nullable()->after('advance_amount');
            }
            if (!Schema::hasColumn('bilty_advance_details', 'bank_name')) {
                $table->string('bank_name', 150)->nullable()->after('utr_number');
            }
            if (!Schema::hasColumn('bilty_advance_details', 'bank_account_no')) {
                $table->string('bank_account_no', 50)->nullable()->after('bank_name');
            }
            if (!Schema::hasColumn('bilty_advance_details', 'bank_ifsc')) {
                $table->string('bank_ifsc', 20)->nullable()->after('bank_account_no');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bilty_advance_details', function (Blueprint $table) {
            $cols = array_filter(
                ['utr_number', 'bank_name', 'bank_account_no', 'bank_ifsc'],
                fn ($col) => Schema::hasColumn('bilty_advance_details', $col)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
