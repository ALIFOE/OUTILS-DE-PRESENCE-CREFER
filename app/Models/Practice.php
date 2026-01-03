<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Practice extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'st_practices';

    protected $fillable = [
        'name',
        'date',
        'start_date',
        'end_date',
        'description',
        'notes',
        'practiceType',
        'practiceStatus',
        'practiceLocation',
    ];

    protected $casts = [
        'date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Get the attendances for this practice.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'practice_id');
    }
}
