<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use App\Models\Concerns\UsesUuidPrimaryKey;
use App\Models\Contracts\Imageable;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Permission\Traits\HasRoles;

/**
 * A tenant's user. This model only ever runs against a tenant's own database
 * connection — its ACL (roles/permissions) is independent from the central
 * ACL (see App\Models\CentralUser and docs/architecture/plans-modules-permissions.md
 * section 5).
 *
 * Two-factor authentication comes from Laravel Fortify's
 * TwoFactorAuthenticatable (TOTP secret + recovery codes, encrypted).
 *
 * @property string $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])]
class User extends Authenticatable implements Imageable, MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasImage, HasRoles, Notifiable, TwoFactorAuthenticatable, UsesUuidPrimaryKey;

    protected string $guard_name = 'web';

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
            'two_factor_confirmed_at' => 'datetime',
        ];
    }
}
