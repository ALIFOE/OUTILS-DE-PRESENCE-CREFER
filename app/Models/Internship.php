<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Internship extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'st_internships';

    protected $fillable = [
        'title',
        'description',
        'startDate',
        'endDate',
        'duration',
        'report',
        'company',
        'place',
    ];

    protected $casts = [
        'startDate' => 'date',
        'endDate' => 'date',
    ];
}
