<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Race extends Model
{
    protected $guarded = [];
    protected $casts = ['active' => 'boolean', 'distance_km' => 'float'];

    public function registrations() { return $this->hasMany(Registration::class); }

    public function priceFor(string $runnerType): int
    {
        return $runnerType === 'international' ? $this->price_usd : $this->price_tzs;
    }
}
