<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('invoice_bulties') || !Schema::hasTable('bulties') || !Schema::hasTable('invoices')) {
            return;
        }

        $now = now();

        DB::statement("
            INSERT IGNORE INTO invoice_bulties (invoice_id, bulty_id, created_at, updated_at)
            SELECT b.invoice_id, b.id, ?, ?
            FROM bulties b
            INNER JOIN invoices i ON i.id = b.invoice_id
            WHERE b.invoice_id IS NOT NULL
        ", [$now, $now]);

        DB::statement("
            INSERT IGNORE INTO invoice_bulties (invoice_id, bulty_id, created_at, updated_at)
            SELECT b.toll_invoice_id, b.id, ?, ?
            FROM bulties b
            INNER JOIN invoices i ON i.id = b.toll_invoice_id
            WHERE b.toll_invoice_id IS NOT NULL
        ", [$now, $now]);
    }

    public function down(): void
    {
        // Backfill migration does not remove existing invoice_bulties rows on rollback.
    }
};
