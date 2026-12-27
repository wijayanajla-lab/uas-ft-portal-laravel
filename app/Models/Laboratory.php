<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Laboratory extends Model
{
    protected $fillable = [
        'code',
        'name',
        'location',
        'head_lecturer',
        'capacity',
        'description',
    ];

    public function schedules(): HasMany
    {
        return $this->hasMany(LabSchedule::class);
    }
}