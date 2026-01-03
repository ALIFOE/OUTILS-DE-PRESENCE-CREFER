<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'st_courses';

    protected $fillable = [
        'name',
        'code',
        'description',
    ];

    /**
     * Get the class sessions for this course.
     */
    public function classSessions(): HasMany
    {
        return $this->hasMany(ClassSession::class, 'course_id');
    }

    /**
     * Get the attendances for this course.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'course_id');
    }
}
