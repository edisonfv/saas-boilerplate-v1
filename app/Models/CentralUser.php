<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use App\Models\Concerns\UsesUuidPrimaryKey;
use App\Models\Contracts\Imageable;
use Database\Factories\CentralUserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Platform staff (super-admin, support, billing, sales). Independent from the
 * per-tenant `User` model and ACL — see docs/architecture/plans-modules-permissions.md
 * section 5.
 *
 * Staff can turn on two-factor authentication with Fortify's
 * TwoFactorAuthenticatable (TOTP secret + recovery codes, encrypted), like
 * tenant users; see Modules\Central\Http\Controllers\SecurityController.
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
class CentralUser extends Authenticatable implements Imageable, MustVerifyEmail
{
    /** @use HasFactory<CentralUserFactory> */
    use HasFactory, HasImage, HasRoles, Notifiable, TwoFactorAuthenticatable, UsesUuidPrimaryKey;

    protected string $guard_name = 'central';

    /**
     * Set when this staff member attends booked support sessions.
     *
     * @return HasOne<SupportTechnician, $this>
     */
    public function supportTechnician(): HasOne
    {
        return $this->hasOne(SupportTechnician::class);
    }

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
