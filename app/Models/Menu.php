<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $fillable = [
        'nama_menu',
        'kategori',
        'harga',
        'stok',
    ];

    public function sessionOrders(): HasMany
    {
        return $this->hasMany(SessionOrder::class);
    }
}
