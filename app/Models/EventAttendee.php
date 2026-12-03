<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventAttendee extends Model
{
    protected $fillable = [
        'event_id',
        'user_id',
        'guest_name',
        'guest_email',
        'status',
        'registered_at',
        'stripe_payment_intent',
        'amount_paid',
        'payment_status',
    ];

    protected function casts(): array
    {
        return [
            'registered_at' => 'datetime',
            'amount_paid' => 'integer',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
