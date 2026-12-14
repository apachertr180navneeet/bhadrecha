<?php

namespace App\Models;

use App\Traits\CompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LrAdvanceDetailSlip extends Model
{
    use HasFactory, SoftDeletes, CompanyScope;

    protected $table = 'lr_advance_detail_slips';

    public const DEFAULT_PARTICULARS = [
        'एडवांस',
        'खाली करवाई',
        'LOADING SHEET UNLOADING',
        'HUNUMANA MOHNIYA BORDER CHAGAHT',
        'SHINGHPUR BORDER',
        'UNLOADING',
        'MOLTAI BETUL BORDER',
        'ADVANCE CEMENT',
        'CHAKGAHT BORDER',
        'POLICE RTO JABLPUR',
        'SPERYE',
        'FAVDDA',
        'SETRING CAVER OUR JUTA',
        'GADI KA KAM HUYA MAIT',
        'GADI DHULWAI',
        'TAYER BANWAI PALTI HARISH J',
        'RESVING OKK',
        'CASH DEFF',
    ];

    protected $fillable = [
        'company_id',
        'branch_id',
        'slip_no',
        'date',
        'vehicle_id',
        'vehicle_number',
        'driver_id',
        'driver_name',
        'diesel_liter',
        'pump_location',
        'origin',
        'destination',
        'primary_bulty_id',
        'primary_lr_no',
        'gross_advance',
        'hp_pump_advance',
        'three_bulty_amount',
        'manual_less_amount',
        'total_less_amount',
        'net_advance',
        'staff_id',
        'staff_name',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'date' => 'date',
        'gross_advance' => 'decimal:2',
        'hp_pump_advance' => 'decimal:2',
        'three_bulty_amount' => 'decimal:2',
        'manual_less_amount' => 'decimal:2',
        'total_less_amount' => 'decimal:2',
        'net_advance' => 'decimal:2',
    ];

    public static function generateSlipNo(): string
    {
        $prefix = 'LRAS-' . date('ym') . '-';
        $last = static::withTrashed()
            ->where('slip_no', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('slip_no');

        $nextNum = 1;
        if ($last && preg_match('/(\d+)$/', $last, $matches)) {
            $nextNum = ((int) $matches[1]) + 1;
        }

        return $prefix . str_pad((string) $nextNum, 4, '0', STR_PAD_LEFT);
    }

    public function allItems()
    {
        return $this->hasMany(LrAdvanceDetailSlipItem::class, 'lr_advance_detail_slip_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function items()
    {
        return $this->hasMany(LrAdvanceDetailSlipItem::class, 'lr_advance_detail_slip_id')
            ->where(function ($q) {
                $q->where('item_type', 'addition')->orWhereNull('item_type');
            })
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function deductionItems()
    {
        return $this->hasMany(LrAdvanceDetailSlipItem::class, 'lr_advance_detail_slip_id')
            ->where('item_type', 'deduction')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function primaryBulty()
    {
        return $this->belongsTo(Bulty::class, 'primary_bulty_id');
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
