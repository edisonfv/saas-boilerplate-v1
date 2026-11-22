<?php

namespace App\Models;

use App\Models\Concerns\UsesUuidPrimaryKey;
use App\Policies\AttachmentPolicy;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * A private file attached to any tenant entity, stored in the tenant
 * database's own `attachments` table — the tenant-side twin of the central
 * App\Models\Attachment (which stays on the central connection because
 * support tickets are central even when a tenant opens them). Add
 * App\Models\Concerns\HasTenantAttachments to a tenant model and register
 * its alias in the morph map. Files go to the tenant-suffixed private
 * "local" disk; downloads go through AttachmentPolicy (map the owner in
 * AttachmentPolicy::guardedEntity()).
 *
 * @property string $id
 * @property string $attachable_type
 * @property string $attachable_id
 * @property string|null $uploaded_by
 * @property string $disk
 * @property string $path
 * @property string $original_name
 * @property string|null $mime_type
 * @property int $size
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Model $attachable
 */
#[Fillable(['uploaded_by', 'disk', 'path', 'original_name', 'mime_type', 'size'])]
#[Table('attachments')]
#[UsePolicy(AttachmentPolicy::class)]
class TenantAttachment extends Model
{
    use UsesUuidPrimaryKey;

    /** Private disk, suffixed per tenant by stancl/tenancy. */
    public const Disk = 'local';

    /**
     * @return MorphTo<Model, $this>
     */
    public function attachable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'size' => 'integer',
        ];
    }
}
