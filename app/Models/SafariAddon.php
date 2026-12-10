<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafariAddon extends Model
{
    protected $guarded = [];

    protected $casts = ['active' => 'boolean'];

    public function priceFor(): int
    {
        return $this->price_tzs;
    }
}
