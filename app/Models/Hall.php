<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hall extends Model
{
    protected $fillable = [
        'cinema_id', 'name', 'rows', 'seats_per_row', 'capacity', 'type', 'is_active',
    ];

    public function cinema(): BelongsTo
    {
        return $this->belongsTo(Cinema::class);
    }

    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'standard' => 'Стандартный',
            'vip'      => 'VIP',
            'imax'     => 'IMAX',
            '3d'       => '3D',
            default    => $this->type,
        };
    }
}
