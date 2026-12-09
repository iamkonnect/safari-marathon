<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarathonRequirement extends Model
{
    protected $fillable = ['title', 'details', 'category', 'active', 'sort'];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }
}
