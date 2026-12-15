<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupBuy extends Model
{
    protected $guarded = [];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getPersenAttribute(): int
    {
        return min(100, (int) round(($this->peserta_saat_ini / max(1, $this->target_peserta)) * 100));
    }
}