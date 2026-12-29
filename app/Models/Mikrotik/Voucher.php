<?php

namespace App\Models\Mikrotik;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Voucher extends Model
{
    use HasFactory;
    
    public $table = 'mikrotik_vouchers';

    protected $fillable = [
        'mikrotik_voucher_profile_id', 'batch_code', 'type', 'username',
        'password', 'status', 'synced_at', 'sold_at',
    ];

    protected $casts = [
        'synced_at' => 'datetime',
        'sold_at' => 'datetime',
    ];

    protected $hidden = ['password'];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(VoucherProfile::class, 'mikrotik_voucher_profile_id');
    }
}
