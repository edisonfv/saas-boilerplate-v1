<?php

namespace App\Models\Concerns;

use App\Models\TenantAttachment;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Gives a tenant model a polymorphic `attachments` relation backed by the
 * tenant database's `attachments` table (central models use
 * HasAttachments instead). The model must also be registered in the morph
 * map (AppServiceProvider).
 */
trait HasTenantAttachments
{
    /**
     * @return MorphMany<TenantAttachment, $this>
     */
    public function attachments(): MorphMany
    {
        return $this->morphMany(TenantAttachment::class, 'attachable');
    }
}
