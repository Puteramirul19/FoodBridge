<?php

namespace App\Models;

use App\Enums\PartnerType;
use App\Support\PhoneNumber;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/** A shop, kitchen or community group that gives food away. */
class Partner extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type', 'area', 'address', 'phone', 'about'];

    protected function casts(): array
    {
        return [
            'type' => PartnerType::class,
            'approved_at' => 'datetime',
        ];
    }

    protected function phone(): Attribute
    {
        return Attribute::set(fn (string $value) => PhoneNumber::normalise($value));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    public function rescues(): HasManyThrough
    {
        return $this->hasManyThrough(Rescue::class, Listing::class);
    }

    /** Approved by an admin, and the account is not suspended. */
    public function isVisible(): bool
    {
        return $this->approved_at !== null && $this->user->is_active;
    }

    public function scopeVisible(Builder $query): void
    {
        $query->whereNotNull('approved_at')
            ->whereHas('user', fn (Builder $user) => $user->where('is_active', true));
    }
}
