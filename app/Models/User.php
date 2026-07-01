<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\Teacher\TeacherAttendanceStatus;
use App\Models\Circle\Circle;
use App\Models\Exam\Exam;
use App\Models\Exam\ExamRequest;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function circle(): BelongsTo
    {
        return $this->belongsTo(Circle::class);
    }

    public function teachingCircles(): HasMany
    {
        return $this->hasMany(Circle::class, 'teacher_id');
    }

    public function tajweedCourses(): BelongsToMany
    {
        return $this->belongsToMany(
            TajweedCourse::class,
            'user_tajweed_courses'
        )->withPivot([
                    'certificate_number',
                    'grade',
                    'completed_at',
                    'notes',
                ])->withTimestamps();
    }

    public function StudentProgresssAsStudent(): HasMany
    {
        return $this->hasMany(StudentProgress::class, 'student_id');
    }

    public function StudentProgresssAsTeacher(): HasMany
    {
        return $this->hasMany(StudentProgress::class, 'teacher_id');
    }

    public function examRequestsAsStudent(): HasMany
    {
        return $this->hasMany(ExamRequest::class, 'student_id');
    }

    public function examRequestsAsTeacher(): HasMany
    {
        return $this->hasMany(ExamRequest::class, 'teacher_id');
    }

    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class, 'student_id');
    }

    public function conductedExams(): HasMany
    {
        return $this->hasMany(Exam::class, 'examiner_id');
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(TeacherAttendanceStatus::class, 'teacher_id');
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'student_id');
    }

    public function financialTransactions(): HasMany
    {
        return $this->hasMany(FinancialTransaction::class, 'created_by');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

}
