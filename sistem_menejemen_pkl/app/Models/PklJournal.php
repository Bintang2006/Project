<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PklJournal extends Model
{
    use HasFactory;

    protected $fillable = [
        'pkl_application_id',
        'log_date',
        'activity',
    ];

    protected function casts(): array
    {
        return [
            'log_date' => 'date',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(PklApplication::class, 'pkl_application_id');
    }
}

