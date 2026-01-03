<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentEvent extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'st_student_events';

    protected $fillable = [
        'title',
        'description',
        'date',
        'event_type',
        'target_id',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    /**
     * Get the profile (target) for this event.
     */
    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'target_id');
    }
}
