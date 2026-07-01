<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TajweedCourse extends Model
{
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'user_tajweed_courses'
        )->withPivot([
                    'certificate_number',
                    'grade',
                    'completed_at',
                    'notes',
                ])->withTimestamps();
    }
}
