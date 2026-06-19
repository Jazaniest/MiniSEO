<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Target extends Model
{
    protected $fillable = ['event_id', 'target_number'];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function athletes(): BelongsToMany
    {
        return $this->belongsToMany(Athlete::class, 'target_athlete', 'target_id', 'athlete_id')
            ->withPivot('position')
            ->orderByPivot('position');
    }

    public function ends(): HasMany
    {
        return $this->hasMany(End::class);
    }
}
