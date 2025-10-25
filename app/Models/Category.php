<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
        'color',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function resolutions(): HasMany
    {
        return $this->hasMany(Resolution::class);
    }

    public function activeResolutions(): HasMany
    {
        return $this->hasMany(Resolution::class)->where('status', '!=', 'archived');
    }
}
