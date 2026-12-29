<?php

namespace App\Models\Mikrotik;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMikrotik extends Model
{
    use HasFactory;

    public $table = 'mikrotik_payments';
    protected $dates = ['deleted_at'];

    protected $guarded = [];

    public function voucher()
    {
        return $this->belongsTo(\App\Models\Mikrotik\Voucher::class, 'mikrotik_voucher_id','id');
    }
}
