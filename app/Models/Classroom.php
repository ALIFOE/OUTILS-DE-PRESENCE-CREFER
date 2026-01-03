<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Classroom extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'st_classrooms';

    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Get the profiles for this classroom.
     */
    public function profiles(): HasMany
    {
        return $this->hasMany(Profile::class, 'classroom_id');
    }

    /**
     * Get the profile academic years for this classroom.
     */
    public function profileAcademicYears(): HasMany
    {
        return $this->hasMany(ProfileAcademicYear::class, 'class_id');
    }
}
