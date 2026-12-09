<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RaceDayEvent extends Model
{
    protected $fillable = ['title', 'starts_at', 'location', 'description', 'visible', 'sort'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'visible' => 'boolean',
        ];
    }
}
