<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Score extends Model
{
    protected $fillable = ['end_id', 'athlete_id', 'arrow_number', 'score'];

    public function end(): BelongsTo
    {
        return $this->belongsTo(End::class);
    }

    public function athlete(): BelongsTo
    {
        return $this->belongsTo(Athlete::class);
    }

    /**
     * Get numeric value of score
     */
    public function getNumericScoreAttribute(): int
    {
        return $this->score === 'M' ? 0 : (int) $this->score;
    }
}
