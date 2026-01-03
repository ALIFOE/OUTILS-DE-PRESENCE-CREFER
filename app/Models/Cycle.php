<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cycle extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'st_cycles';

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'description',
    ];

    /**
     * Get the profiles for this cycle.
     */
    public function profiles(): HasMany
    {
        return $this->hasMany(Profile::class, 'cycle_id');
    }

    /**
     * Get the profile academic years for this cycle.
     */
    public function profileAcademicYears(): HasMany
    {
        return $this->hasMany(ProfileAcademicYear::class, 'cycle_id');
    }
}
