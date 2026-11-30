<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pc extends Model
{
    protected $fillable = [
        'kode_pc',
        'pc_category_id',
        'spesifikasi',
        'status',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(PcCategory::class, 'pc_category_id');
    }

    public function billingSession(): HasMany
    {
        return $this->hasMany(BillingSession::class);
    }

    public function activeSession(): HasOne
    {
        return $this->hasOne(BillingSession::class)->where('status', 'aktif');
    }
}
