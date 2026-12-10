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
