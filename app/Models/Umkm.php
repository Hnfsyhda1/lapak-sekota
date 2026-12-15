<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'grafik_omzet' => 'array',
        ];
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}