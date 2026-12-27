<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LabSchedule extends Model
{
    protected $fillable = [
        'laboratory_id',
        'course_name',
        'class_name',
        'day_of_week',
        'time_slot',
        'instructor',
    ];

    public function laboratory(): BelongsTo
    {
        return $this->belongsTo(Laboratory::class);
    }
}