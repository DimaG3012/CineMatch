<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cinema extends Model
{
    protected $fillable = [
        'name', 'address', 'city', 'phone', 'email',
        'description', 'image', 'lat', 'lng', 'is_active',
    ];

    public function halls(): HasMany
    {
        return $this->hasMany(Hall::class);
    }
}
