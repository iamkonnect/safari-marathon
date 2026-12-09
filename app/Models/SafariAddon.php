<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafariAddon extends Model
{
    protected $guarded = [];
    protected $casts = ['active' => 'boolean'];

    public function priceFor(string $runnerType): int
    {
        return $runnerType === 'international' ? $this->price_usd : $this->price_tzs;
    }
}
