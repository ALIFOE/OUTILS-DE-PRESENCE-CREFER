<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attendance extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'st_attendances';

    protected $fillable = [
        'date',
        'target_id',
        'is_student',
        'course_id',
        'is_for_day',
        'practice_id',
        'time_slot',
        'is_late',
        'notes',
        'reasons',
    ];

    protected $casts = [
        'date' => 'date',
        'is_student' => 'boolean',
        'is_for_day' => 'boolean',
        'is_late' => 'boolean',
    ];

    /**
     * Get the profile (target) for this attendance.
     */
    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'target_id');
    }

    /**
     * Get the course for this attendance.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    /**
     * Get the practice for this attendance.
     */
    public function practice(): BelongsTo
    {
        return $this->belongsTo(Practice::class, 'practice_id');
    }

    /**
     * Get the hour for this attendance.
     */
    public function hour(): BelongsTo
    {
        return $this->belongsTo(Hour::class, 'hour_id');
    }
}
