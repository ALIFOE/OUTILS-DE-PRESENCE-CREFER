<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Setting extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'eg_settings';

    protected $fillable = [
        'landing_title',
        'vision_title',
        'vision_texts',
        'advantages_title',
        'tips_title',
        'socials',
    ];

    protected $casts = [
        'landing_title' => 'array',
        'vision_title' => 'array',
        'vision_texts' => 'array',
        'socials' => 'array',
    ];
}
