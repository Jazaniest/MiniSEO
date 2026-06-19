<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = ['name', 'date', 'location', 'description'];

    public function divisions(): HasMany
    {
        return $this->hasMany(Division::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function athletes(): HasMany
    {
        return $this->hasMany(Athlete::class);
    }

    public function targets(): HasMany
    {
        return $this->hasMany(Target::class);
    }
}
