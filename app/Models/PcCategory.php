<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PcCategory extends Model
{
    protected $fillable = [
        'nama_kategori',
        'tarif_per_jam',
        'deskripsi',
    ];

    public function pcs(): HasMany
    {
        return $this->hasMany(Pc::class, 'pc_category_id');
    }
}
