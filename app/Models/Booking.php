<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_reference',
        'user_id',
        'event_id',
        'ticket_tier_id',
        'ticket_quantity',
        'unit_price',
        'coupon_id',
        'discount_amount',
        'total_price',
        'payment_id',
        'payment_method',
        'payment_status',
        'status',
        'checked_in_at',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_price' => 'decimal:2',
            'ticket_quantity' => 'integer',
            'checked_in_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function ticketTier(): BelongsTo
    {
        return $this->belongsTo(TicketTier::class, 'ticket_tier_id');
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function isCheckedIn(): bool
    {
        return $this->status === 'attended' || $this->checked_in_at !== null;
    }

    public static function generateReference(): string
    {
        do {
            $year = date('Y');
            $randomCode = strtoupper(Str::random(5));
            $reference = "EVT-{$year}-{$randomCode}";
        } while (static::where('booking_reference', $reference)->exists());

        return $reference;
    }
}
