<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{
    protected $fillable = [
        'title',
        'start_from',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'start_from' => 'date',
    ];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }
}

