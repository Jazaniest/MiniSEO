<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class End extends Model
{
    protected $fillable = ['target_id', 'end_number'];

    public function target(): BelongsTo
    {
        return $this->belongsTo(Target::class);
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }
}
