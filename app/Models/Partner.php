<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string|null $logo_path
 */
class Partner extends Model
{
    protected $fillable = [
        'name',
        'contact_name',
        'email',
        'phone',
        'website',
        'description',
        'logo_path',
        'active',
        'sort',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }
}
