<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LrAdvanceDetailSlipItem extends Model
{
    use HasFactory;

    protected $table = 'lr_advance_detail_slip_items';

    protected $fillable = [
        'lr_advance_detail_slip_id',
        'item_type',
        'particular_name',
        'amount',
        'bulty_id',
        'lr_no',
        'sort_order',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    public function slip()
    {
        return $this->belongsTo(LrAdvanceDetailSlip::class, 'lr_advance_detail_slip_id');
    }

    public function bulty()
    {
        return $this->belongsTo(Bulty::class, 'bulty_id');
    }
}
