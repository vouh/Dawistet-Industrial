<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'must_change_password', 'temp_password'])]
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
        ];
    }

    public const SUPER_ADMIN = 'super_admin';

    public const ADMIN = 'admin';

    public const ROLES = [self::ADMIN, self::SUPER_ADMIN];

    public static function roleLabel(string $role): string
    {
        return $role === self::SUPER_ADMIN ? 'a super admin' : 'an admin';
    }

    /** Super admins manage admin accounts and cannot be deleted while they hold the role. */
    public function isSuperAdmin(): bool
    {
        return $this->role === self::SUPER_ADMIN;
    }
}
