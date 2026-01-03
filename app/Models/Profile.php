<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Profile extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'profiles';

    protected $fillable = [
        'user_id',
        'cycle_id',
        'classroom_id',
        'email',
        'phone',
        'first_name',
        'last_name',
        'avatar',
        'sex',
        'dob',
        'pob',
        'nationality',
        'subjects_taught',
        'prefecture',
        'last_degree',
        'degree_date',
        'user_type',
        'address',
        'emergency',
    ];

    protected $casts = [
        'address' => 'array',
        'emergency' => 'array',
    ];

    /**
     * Get the cycle for this profile.
     */
    public function cycle(): BelongsTo
    {
        return $this->belongsTo(Cycle::class);
    }

    /**
     * Get the classroom for this profile.
     */
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * Get the profile academic years.
     */
    public function profileAcademicYears(): HasMany
    {
        return $this->hasMany(ProfileAcademicYear::class, 'student_id');
    }

    /**
     * Get the attendances for this profile.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'target_id');
    }

    /**
     * Get the student events for this profile.
     */
    public function studentEvents(): HasMany
    {
        return $this->hasMany(StudentEvent::class, 'target_id');
    }

    /**
     * Get the full name attribute.
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
