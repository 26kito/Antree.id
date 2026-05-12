<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QueueSession extends Model
{
    protected $fillable = [
        'business_id',
        'session_date',
        'status',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function queues(): HasMany
    {
        return $this->hasMany(Queue::class);
    }
}
