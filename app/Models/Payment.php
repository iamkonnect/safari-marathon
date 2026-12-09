<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $guarded = [];
    protected $casts = ['raw' => 'array', 'confirmed_at' => 'datetime'];

    public function registration() { return $this->belongsTo(Registration::class); }
}
