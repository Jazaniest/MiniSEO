<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Athlete extends Model
{
    protected $fillable = [
        'event_id',
        'name',
        'club',
        'bib_number',
        'division_id',
        'category_id',
        'gender',
        'birth_date',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function targets(): BelongsToMany
    {
        return $this->belongsToMany(Target::class, 'target_athlete', 'athlete_id', 'target_id')
            ->withPivot('position');
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }

    public function getTotalScoreAttribute(): int
    {
        return $this->scores->sum(function ($score) {
            return $score->score === 'M' ? 0 : (int) $score->score;
        });
    }
}
