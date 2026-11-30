<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BillingSession extends Model
{
    protected $fillable = [
        'pc_id',
        'user_id',
        'nama_pelanggan',
        'waktu_mulai',
        'waktu_selesai',
        'durasi_menit',
        'tarif_per_jam',
        'biaya_pc',
        'biaya_fnb',
        'total_bayar',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'waktu_mulai' => 'datetime',
            'waktu_selesai' => 'datetime',
        ];
    }

    public function pc(): BelongsTo
    {
        return $this->belongsTo(Pc::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(SessionOrder::class, 'billing_session_id');
    }
}
