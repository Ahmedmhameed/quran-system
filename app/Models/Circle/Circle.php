<?php

namespace App\Models\Circle;

use App\Models\StudentProgress;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Circle extends Model
{
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function students(): HasMany
    {
        return $this->hasMany(User::class, 'circle_id');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(CircleType::class, 'circle_type_id');
    }

    public function StudentProgresss(): HasMany
    {
        return $this->hasMany(StudentProgress::class);
    }
}
