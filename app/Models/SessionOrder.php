<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionOrder extends Model
{
    protected $fillable = [
        'billing_session_id',
        'menu_id',
        'qty',
        'harga_satuan',
        'subtotal',
    ];

    public function billingSession(): BelongsTo
    {
        return $this->belongsTo(BillingSession::class, 'billing_session_id');
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }
}
