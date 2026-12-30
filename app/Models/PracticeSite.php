<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PracticeSite extends Model
{
    use HasFactory;

    protected $table = 'practice_sites';

    protected $fillable = [
        'name',
        'study_program',
        'facility_type',
        'city',
        'quota',
        'period_short',
        'period_full',
        'mou_status',
        'ci_contact',
        'address',
        'search_keywords',
    ];

    protected $casts = [
        'quota' => 'integer',
    ];
}