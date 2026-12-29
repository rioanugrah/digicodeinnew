<?php

namespace App\Models\Mikrotik;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class VoucherProfile extends Model
{
    use HasFactory;

    public $table = 'mikrotik_voucher_profiles';

    protected $fillable = [
        'name', 'type', 'router_profile', 'price', 'duration_minutes',
        'speed_label', 'is_active',
    ];

    protected $casts = [
        'price' => 'integer',
        'duration_minutes' => 'integer',
        'is_active' => 'boolean',
    ];

    public function vouchers(): HasMany
    {
        return $this->hasMany(Voucher::class, 'mikrotik_voucher_profile_id');
    }
}
