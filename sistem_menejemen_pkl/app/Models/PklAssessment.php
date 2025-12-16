<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PklAssessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'pkl_application_id',
        'assessor_name',
        'assessor_role',
        'score',
        'notes',
        'assessed_at',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'assessed_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(PklApplication::class, 'pkl_application_id');
    }
}

