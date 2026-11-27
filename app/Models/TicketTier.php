<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketTier extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'price',
        'total_tickets',
        'available_tickets',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'total_tickets' => 'integer',
            'available_tickets' => 'integer',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function isSoldOut(): bool
    {
        return $this->available_tickets <= 0;
    }

    public function getFormattedPriceAttribute(): string
    {
        return $this->price <= 0 ? 'Free' : '₹' . number_format($this->price, 2);
    }
}
