<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hour extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'st_hours';

    protected $fillable = [
        'time_slot',
    ];

    /**
     * Get the class sessions for this hour.
     */
    public function classSessions(): HasMany
    {
        return $this->hasMany(ClassSession::class, 'hour_id');
    }

    /**
     * Get the attendances for this hour.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'hour_id');
    }
}
