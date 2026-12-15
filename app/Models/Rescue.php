<?php

namespace App\Models;

use App\Enums\RescueStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Portions of a listing reserved by one person.
 *
 * Change the status through RescueService, which keeps the listing's portions
 * in step. Rows are never deleted.
 */
class Rescue extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'portions', 'code'];

    protected $attributes = ['status' => 'reserved'];

    protected function casts(): array
    {
        return [
            'status' => RescueStatus::class,
            'portions' => 'integer',
            'closed_at' => 'datetime',
        ];
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function state(): RescueStatus
    {
        return $this->status === RescueStatus::Reserved && $this->listing->pickup_until->isPast()
            ? RescueStatus::Missed
            : $this->status;
    }

    /** Reserved, with the pickup window still open or yet to open. */
    public function scopeUpcoming(Builder $query): void
    {
        $query->where('status', RescueStatus::Reserved)
            ->whereHas('listing', fn (Builder $listing) => $listing->where('pickup_until', '>', now()));
    }
}
