<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    protected $fillable = [
        'enrollment_id',
        'midterm',
        'finals',
        'final_grade',
        'remarks',
        'released_at',
    ];

    protected $casts = [
        'midterm'      => 'float',
        'finals'       => 'float',
        'final_grade'  => 'float',
        'released_at'  => 'datetime',
    ];

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }
}
