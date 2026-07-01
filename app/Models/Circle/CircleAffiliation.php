<?php

namespace App\Models\Circle;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CircleAffiliation extends Model
{
    public function circleTypes(): HasMany
    {
        return $this->hasMany(CircleType::class, 'affiliation_id');
    }
}
