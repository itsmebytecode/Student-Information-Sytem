<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicTerm extends Model
{
    protected $fillable = [
        'label',
        'school_year',
        'is_active',
        'enrollment_open',
    ];

    protected $casts = [
        'is_active'       => 'boolean',
        'enrollment_open' => 'boolean',
    ];

    public function sections(): HasMany
    {
        return $this->hasMany(Section::class, 'term_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'term_id');
    }

    public function feeSchedules(): HasMany
    {
        return $this->hasMany(FeeSchedule::class, 'term_id');
    }

    public function paymentRecords(): HasMany
    {
        return $this->hasMany(PaymentRecord::class, 'term_id');
    }
}
