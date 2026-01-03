<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProfileAcademicYear extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'profile_academic_years';

    protected $fillable = [
        'student_id',
        'academic_year_id',
        'cycle_id',
        'enrollmentStatus',
        'class_id',
    ];

    /**
     * Get the student (profile) for this record.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'student_id');
    }

    /**
     * Get the academic year for this record.
     */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    /**
     * Get the cycle for this record.
     */
    public function cycle(): BelongsTo
    {
        return $this->belongsTo(Cycle::class, 'cycle_id');
    }

    /**
     * Get the classroom for this record.
     */
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class, 'class_id');
    }
}
