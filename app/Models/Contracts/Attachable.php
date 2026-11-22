<?php

namespace App\Models\Contracts;

use App\Models\Attachment;
use App\Models\TenantAttachment;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * A model that can own files. Implement it together with the
 * App\Models\Concerns\HasAttachments trait (central models) or
 * HasTenantAttachments (tenant models), and register the model's alias in
 * the morph map (AppServiceProvider).
 */
interface Attachable
{
    /**
     * @return MorphMany<Attachment|TenantAttachment, covariant \Illuminate\Database\Eloquent\Model>
     */
    public function attachments(): MorphMany;

    /**
     * Implemented by Eloquent\Model (declared without a native return type
     * there, so it can't be added here either).
     *
     * @return string
     */
    public function getMorphClass();

    /**
     * @return mixed
     */
    public function getKey();
}
