<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CitizenRequest extends Model
{
    protected $guarded = [];

    public function offers()
    {
        return $this->hasMany(RequestOffer::class);
    }
}