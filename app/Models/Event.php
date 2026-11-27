<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'organizer_id',
        'title',
        'slug',
        'description',
        'banner_image',
        'venue',
        'city',
        'event_date',
        'start_time',
        'end_time',
        'price',
        'total_tickets',
        'available_tickets',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'price' => 'decimal:2',
            'total_tickets' => 'integer',
            'available_tickets' => 'integer',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($event) {
            if (empty($event->slug)) {
                $baseSlug = Str::slug($event->title);
                $slug = $baseSlug;
                $counter = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }
                $event->slug = $slug;
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function ticketTiers(): HasMany
    {
        return $this->hasMany(TicketTier::class)->orderBy('price', 'asc');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class)->latest();
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('event_date', '>=', now()->toDateString());
    }

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function ($q, $search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('venue', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        });

        $query->when($filters['category'] ?? false, function ($q, $category) {
            $q->whereHas('category', function ($sub) use ($category) {
                $sub->where('slug', $category);
            });
        });

        $query->when($filters['city'] ?? false, function ($q, $city) {
            $q->where('city', $city);
        });

        $query->when(isset($filters['type']), function ($q) use ($filters) {
            if ($filters['type'] === 'free') {
                $q->where('price', '<=', 0);
            } elseif ($filters['type'] === 'paid') {
                $q->where('price', '>', 0);
            }
        });

        return $query;
    }

    public function isFree(): bool
    {
        return (float) $this->price <= 0;
    }

    public function isSoldOut(): bool
    {
        return $this->available_tickets <= 0;
    }

    public function getFormattedPriceAttribute(): string
    {
        return $this->isFree() ? 'Free' : '₹' . number_format($this->price, 2);
    }

    public function getBannerUrlAttribute(): string
    {
        if ($this->banner_image && str_starts_with($this->banner_image, 'http')) {
            return $this->banner_image;
        }
        if ($this->banner_image && file_exists(public_path('storage/' . $this->banner_image))) {
            return asset('storage/' . $this->banner_image);
        }
        return 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1200&auto=format&fit=crop&q=80';
    }
}
