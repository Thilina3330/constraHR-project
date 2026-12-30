<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'password',
        'phone',
        'site_id',
        'nic',
        'role',
        'job_role',
        'joined_date',
        'status',
    ];

    protected static function booted(): void
    {
        static::created(function (User $user): void {
            if (empty($user->user_id)) {
                $user->user_id = 'USR-' . str_pad((string) $user->id, 4, '0', STR_PAD_LEFT);
                $user->saveQuietly();
            }
        });
    }

    public function userCode(): string
    {
        return $this->user_id ?: ('USR-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT));
    }

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id', 'Site_id');
    }

    /**
     * Normalized role label for display and checks.
     */
    public function roleName(): string
    {
        return $this->job_role ?: $this->role ?: 'User';
    }

    /**
     * Only the configured Admin email with Admin role holds full Admin access.
     */
    public function isAdmin(): bool
    {
        $adminEmail = strtolower(trim((string) config('app.admin_email')));
        $userRole = strtolower(trim((string) ($this->job_role ?: $this->role)));

        return $adminEmail !== ''
            && strtolower(trim((string) $this->email)) === $adminEmail
            && $userRole === 'admin';
    }

    /**
     * Non-admin users require explicit Admin approval before accessing the system.
     */
    public function isApproved(): bool
    {
        return $this->isAdmin() || strtolower(trim((string) $this->status)) === 'approved';
    }

    /**
     * Scope users to Admin-approved accounts matching the given role.
     */
    public function scopeApprovedWithRole($query, string $role)
    {
        $normalizedRole = strtolower(trim($role));

        return $query
            ->whereRaw("LOWER(TRIM(COALESCE(status, ''))) = 'approved'")
            ->where(function ($roleQuery) use ($normalizedRole) {
                $roleQuery->whereRaw("LOWER(TRIM(COALESCE(job_role, ''))) = ?", [$normalizedRole])
                    ->orWhere(function ($fallbackQuery) use ($normalizedRole) {
                        $fallbackQuery->where(function ($emptyJobRole) {
                            $emptyJobRole->whereNull('job_role')
                                ->orWhereRaw("TRIM(job_role) = ''");
                        })->whereRaw("LOWER(TRIM(COALESCE(role, ''))) = ?", [$normalizedRole]);
                    });
            });
    }

    /**
     * Return Site_id values assigned to this user (for non-admin site scoping).
     *
     * @return array<int>
     */
    public function assignedSiteIds(): array
    {
        if ($this->isAdmin()) {
            return Site::pluck('Site_id')->map(fn ($id) => (int) $id)->all();
        }

        $ids = [];

        if (!empty($this->site_id)) {
            $ids[] = (int) $this->site_id;
        }

        $normalizedRole = strtolower(trim($this->roleName()));

        if ($normalizedRole === 'site engineer') {
            $engineeredSiteIds = Site::where('site_engineer_id', $this->id)
                ->pluck('Site_id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $ids = array_merge($ids, $engineeredSiteIds);
        } elseif ($normalizedRole === 'site supervisor') {
            $supervisedSiteIds = Site::where('site_supervisor_id', $this->id)
                ->pluck('Site_id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $ids = array_merge($ids, $supervisedSiteIds);
        }

        return array_values(array_unique($ids));
    }

    /**
     * Check whether this user is allowed to access the given site ID.
     */
    public function canAccessSite(int|string|null $siteId): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if ($siteId === null || $siteId === '') {
            return false;
        }

        return in_array((int) $siteId, $this->assignedSiteIds(), true);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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
        ];
    }
}
