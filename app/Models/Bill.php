<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bill extends Model
{
    // These fields are "fillable" (allowed to be saved into the DB)
    protected $fillable = [
        'user_id',
        'title',
        'category',
        'amount',
        'due_date',
        'status',
        'sms_sent'
    ];

    /**
     * Relationship: A bill belongs to a User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}