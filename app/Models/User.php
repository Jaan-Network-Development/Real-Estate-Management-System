<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Scopes\AgencyScope;
use App\Support\Permissions;
use App\Support\Tenancy;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'role', 'phone', 'color', 'is_active', 'employee_code', 'designation'])]
#[Hidden(['password', 'remember_token', 'mfa_secret', 'mfa_recovery_codes'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use Auditable, HasApiTokens, HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'mfa_secret' => 'encrypted',
            'mfa_recovery_codes' => 'encrypted:array',
            'mfa_confirmed_at' => 'datetime',
        ];
    }

    /**
     * @return HasMany<Property, $this>
     */
    public function properties(): HasMany
    {
        return $this->hasMany(Property::class, 'agent_id');
    }

    /**
     * @return HasMany<Booking, $this>
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'agent_id');
    }

    protected static function booted(): void
    {
        static::deleted(function (User $user): void {
            if ($user->photo_path) {
                Storage::disk('local')->delete($user->photo_path);
            }
        });
    }

    /**
     * @return BelongsTo<Agency, $this>
     */
    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    /**
     * Users are not globally scoped (authentication must find them), so
     * every listing of users has to go through this scope.
     *
     * @param  Builder<User>  $query
     */
    public function scopeInCurrentAgency(Builder $query): void
    {
        $query->whereNotNull('agency_id')->where('agency_id', Tenancy::id());
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function hasPermission(string $key): bool
    {
        if ($this->agency_id === null) {
            return false;
        }

        if ($this->isAdmin()) {
            return true;
        }

        if (! array_key_exists($key, Permissions::AGENT_DEFAULTS)) {
            return false;
        }

        $allowed = RolePermission::query()
            ->withoutGlobalScope(AgencyScope::class)
            ->where(['agency_id' => $this->agency_id, 'role' => $this->role, 'permission_key' => $key])
            ->value('allowed');

        return $allowed === null ? Permissions::AGENT_DEFAULTS[$key] : (bool) $allowed;
    }

    public function requiresMfa(): bool
    {
        return $this->isAdmin() || $this->isSuperAdmin();
    }

    public function hasMfaEnabled(): bool
    {
        return $this->mfa_confirmed_at !== null;
    }

    public function resetMfa(): void
    {
        $this->forceFill([
            'mfa_secret' => null,
            'mfa_recovery_codes' => null,
            'mfa_confirmed_at' => null,
            'mfa_last_used_step' => null,
        ])->save();
    }

    public function terminateSessions(): void
    {
        DB::table(config('session.table', 'sessions'))->where('user_id', $this->id)->delete();
    }

    public function initials(): string
    {
        $words = preg_split('/\s+/', trim($this->name));
        $letters = array_map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)), array_filter($words));

        return implode('', array_slice($letters, 0, 2));
    }
}
