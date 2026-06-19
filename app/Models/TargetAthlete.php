<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TargetAthlete extends Model
{
    protected $table = 'target_athlete';

    protected $fillable = ['target_id', 'athlete_id', 'position'];

    public function target(): BelongsTo
    {
        return $this->belongsTo(Target::class);
    }

    public function athlete(): BelongsTo
    {
        return $this->belongsTo(Athlete::class);
    }
}
