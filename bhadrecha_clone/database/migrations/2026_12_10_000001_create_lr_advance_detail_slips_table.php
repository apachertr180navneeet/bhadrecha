<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lr_advance_detail_slips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slip_no')->unique();
            $table->date('date');
            $table->foreignId('vehicle_id')->nullable()->constrained()->nullOnDelete();
            $table->string('vehicle_number')->nullable();
            $table->foreignId('driver_id')->nullable()->constrained()->nullOnDelete();
            $table->string('driver_name')->nullable();
            $table->string('diesel_liter')->nullable()->default('NO');
            $table->string('pump_location')->nullable()->default('NO');
            $table->string('origin')->nullable();
            $table->string('destination')->nullable();
            $table->foreignId('primary_bulty_id')->nullable()->constrained('bulties')->nullOnDelete();
            $table->string('primary_lr_no')->nullable();
            $table->decimal('gross_advance', 12, 2)->default(0);
            $table->decimal('hp_pump_advance', 12, 2)->default(0);
            $table->decimal('three_bulty_amount', 12, 2)->default(0);
            $table->decimal('net_advance', 12, 2)->default(0);
            $table->foreignId('staff_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('staff_name')->nullable();
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['date', 'company_id', 'branch_id']);
            $table->index('vehicle_number');
            $table->index('primary_lr_no');
        });

        Schema::create('lr_advance_detail_slip_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lr_advance_detail_slip_id')
                ->constrained('lr_advance_detail_slips')
                ->cascadeOnDelete();
            $table->string('particular_name');
            $table->decimal('amount', 12, 2)->default(0);
            $table->foreignId('bulty_id')->nullable()->constrained('bulties')->nullOnDelete();
            $table->string('lr_no')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index('lr_no');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lr_advance_detail_slip_items');
        Schema::dropIfExists('lr_advance_detail_slips');
    }
};
