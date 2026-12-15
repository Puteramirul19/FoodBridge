<?php

namespace App\Models;

use App\Enums\Role;
use App\Support\PhoneNumber;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements HasLocalePreference
{
    use HasFactory, Notifiable;

    // role and is_active are deliberately not mass assignable.
    protected $fillable = ['name', 'email', 'phone', 'password', 'locale'];

    protected $hidden = ['password', 'remember_token'];

    protected $attributes = ['is_active' => true];

    protected function casts(): array
    {
        return [
            'role' => Role::class,
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    protected function phone(): Attribute
    {
        return Attribute::set(fn (string $value) => PhoneNumber::normalise($value));
    }

    public function preferredLocale(): ?string
    {
        return $this->locale;
    }

    public function partner(): HasOne
    {
        return $this->hasOne(Partner::class);
    }

    public function rescues(): HasMany
    {
        return $this->hasMany(Rescue::class);
    }
}
