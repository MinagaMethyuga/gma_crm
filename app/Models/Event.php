<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'cover_image',
        'start_date',
        'end_date',
        'address',
        'hall_name',
        'has_seating_capacity',
        'seating_capacity',
        'is_paid',
        'price',
        'public_price',
        'event_type',
        'is_public',
        'format',
        'meeting_link',
        'website_link',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'has_seating_capacity' => 'boolean',
            'is_paid' => 'boolean',
            'is_public' => 'boolean',
            'price' => 'integer',
            'public_price' => 'integer',
        ];
    }

    public function formattedPrice(): string
    {
        if (! $this->is_paid || ! $this->price) {
            return 'Free';
        }

        return '$'.number_format($this->price / 100, 2);
    }

    public function formattedPublicPrice(): string
    {
        if (! $this->is_paid || ! $this->public_price) {
            return 'Free';
        }

        return '$'.number_format($this->public_price / 100, 2);
    }

    public function isVirtual(): bool
    {
        return $this->format === 'virtual';
    }

    public function canViewMeetingLink(?User $user): bool
    {
        if (! $user || ! $this->isVirtual() || ! $this->meeting_link) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        $query = $this->attendees()
            ->where('user_id', $user->id)
            ->where('status', 'registered');

        if ($this->is_paid && $this->price > 0) {
            $query->where('payment_status', 'paid');
        }

        return $query->exists();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function attendees(): HasMany
    {
        return $this->hasMany(EventAttendee::class);
    }

    public function registeredCount(): int
    {
        return $this->attendees()->where('status', 'registered')->count();
    }

    public function isFull(): bool
    {
        if (! $this->has_seating_capacity || ! $this->seating_capacity) {
            return false;
        }

        return $this->registeredCount() >= $this->seating_capacity;
    }
}
