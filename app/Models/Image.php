<?php

namespace App\Models;

use App\Models\Concerns\UsesUuidPrimaryKey;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

/**
 * A public image (profile photo, logo…) owned by any model through a
 * one-to-one polymorphic relation — Laravel's documented `Image` /
 * `imageable` example. Add App\Models\Concerns\HasImage to the owner and
 * register its alias in the morph map (AppServiceProvider).
 *
 * The model has no fixed connection on purpose: it is always reached
 * through its owner, and Eloquent gives related models the owner's
 * connection, so central staff photos live in the central `images` table
 * and tenant users' photos in the tenant database's own `images` table.
 * Files go to the "public" disk, which stancl/tenancy suffixes per tenant.
 *
 * @property string $id
 * @property string $imageable_type
 * @property string $imageable_id
 * @property string $disk
 * @property string $path
 * @property int|null $size bytes; null for images stored before sizes were recorded
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Model $imageable
 */
#[Fillable(['disk', 'path', 'size'])]
class Image extends Model
{
    use UsesUuidPrimaryKey;

    /**
     * The file is removed together with its row.
     */
    protected static function booted(): void
    {
        static::deleted(function (Image $image): void {
            Storage::disk($image->disk)->delete($image->path);
        });
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function imageable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Public URL. Tenant files on the suffixed "public" disk are served by
     * stancl's tenant asset route; central ones through `storage:link`.
     */
    public function url(): string
    {
        return $this->disk === 'public' && tenancy()->initialized
            ? tenant_asset($this->path)
            : Storage::disk($this->disk)->url($this->path);
    }
}
