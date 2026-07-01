<?php

namespace App\Enums\Teacher;

enum TeacherAttendanceStatus: string
{
    case Present = 'present';
    case Absent = 'absent';
    case Late = 'late';
}
