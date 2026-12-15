<?php

namespace App\Models;

use App\Enums\Allergen;
use App\Enums\Diet;
use App\Enums\FoodCategory;
use App\Enums\ListingState;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/**
 * Surplus food with a number of portions and a pickup window.
 *
 * portions_left is changed only by RescueService and ListingController,
 * always with the row locked.
 */
class Listing extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'category', 'diets', 'allergens', 'portions',
        'max_per_person', 'pickup_from', 'pickup_until', 'instructions',
    ];

    protected $attributes = ['diets' => '[]', 'allergens' => '[]'];

    protected function casts(): array
    {
        return [
            'category' => FoodCategory::class,
            'diets' => AsEnumCollection::of(Diet::class),
            'allergens' => AsEnumCollection::of(Allergen::class),
            'portions' => 'integer',
            'portions_left' => 'integer',
            'max_per_person' => 'integer',
            'pickup_from' => 'datetime',
            'pickup_until' => 'datetime',
            'withdrawn_at' => 'datetime',
        ];
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function rescues(): HasMany
    {
        return $this->hasMany(Rescue::class);
    }

    /** Derived from the facts, so nothing has to update rows as time passes. */
    public function state(): ListingState
    {
        return match (true) {
            $this->withdrawn_at !== null => ListingState::Withdrawn,
            $this->pickup_until->isPast() => ListingState::Ended,
            $this->portions_left < 1 => ListingState::Full,
            default => ListingState::Open,
        };
    }

    /** Still running: not withdrawn, and the pickup window has not closed. */
    public function isLive(): bool
    {
        return in_array($this->state(), [ListingState::Open, ListingState::Full], true);
    }

    public function portionsTaken(): int
    {
        return $this->portions - $this->portions_left;
    }

    public function photoUrl(): ?string
    {
        return $this->photo_path ? Storage::disk(config('foodbridge.photo_disk'))->url($this->photo_path) : null;
    }

    public function scopeLive(Builder $query): void
    {
        $query->whereNull('withdrawn_at')->where('pickup_until', '>', now());
    }

    /** What the public can see and reserve. */
    public function scopeAvailable(Builder $query): void
    {
        $query->live()->where('portions_left', '>', 0)
            ->whereHas('partner', fn (Builder $partner) => $partner->visible());
    }
}
