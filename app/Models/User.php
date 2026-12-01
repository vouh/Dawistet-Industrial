<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'must_change_password', 'temp_password', 'suspended_at'])]
#[Hidden(['password', 'remember_token', 'temp_password'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
            'must_change_password' => 'boolean',
            'temp_password' => 'encrypted',
            'suspended_at' => 'datetime',
        ];
    }

    public const SUPER_ADMIN = 'super_admin';

    public const ADMIN = 'admin';

    public const ROLES = [self::ADMIN, self::SUPER_ADMIN];

    public const SUSPENDED_MESSAGE = 'This account is suspended. Ask a super admin to restore it.';

    public static function roleLabel(string $role): string
    {
        return $role === self::SUPER_ADMIN ? 'a super admin' : 'an admin';
    }

    /** Super admins manage admin accounts. */
    public function isSuperAdmin(): bool
    {
        return $this->role === self::SUPER_ADMIN;
    }

    public function isSuspended(): bool
    {
        return $this->suspended_at !== null;
    }

    /** True when this is the only super admin who can still sign in, so it must stay that way. */
    public function isLastActiveSuperAdmin(): bool
    {
        return $this->isSuperAdmin() && ! $this->isSuspended()
            && ! static::where('role', self::SUPER_ADMIN)->whereNull('suspended_at')->whereKeyNot($this->getKey())->exists();
    }
}
