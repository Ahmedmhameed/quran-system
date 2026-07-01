<?php

namespace App\Models\Circle;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CircleType extends Model
{
    public function affiliation(): BelongsTo
    {
        return $this->belongsTo(CircleAffiliation::class, 'affiliation_id');
    }

    public function circles(): HasMany
    {
        return $this->hasMany(Circle::class);
    }
}
