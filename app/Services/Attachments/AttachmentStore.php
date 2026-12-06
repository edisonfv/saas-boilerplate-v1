<?php

namespace App\Services\Attachments;

use App\Models\Attachment;
use App\Models\Contracts\Attachable;
use App\Models\Tenant;
use App\Models\TenantAttachment;
use App\Rules\WithinTenantStorage;
use App\Services\TenantStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Stores uploads for any model using App\Models\Concerns\HasAttachments on
 * the private "attachments" disk. That disk is deliberately not listed in
 * config('tenancy.filesystem.disks'), so files uploaded from a tenant
 * workspace land in the same central location as the console's. Tenant
 * models (HasTenantAttachments) store on the tenant-suffixed private
 * "local" disk instead, so their files stay inside the tenant and count
 * against the plan's storage limit (App\Services\TenantStorage).
 */
class AttachmentStore
{
    public const Disk = 'attachments';

    /** Allowed extensions for uploads. */
    public const AllowedMimes = 'pdf,png,jpg,jpeg,webp,gif,txt,csv,doc,docx,xls,xlsx,zip';

    /** Max size per file, in kilobytes. */
    public const MaxKilobytes = 10240;

    public const MaxFiles = 5;

    public function __construct(private TenantStorage $storage) {}

    /**
     * @param  array<int, UploadedFile>  $files
     * @param  string|null  $uploadedBy  id of the uploader (central user for central owners, tenant user for tenant owners)
     */
    public function store(Attachable $owner, array $files, ?string $uploadedBy = null): void
    {
        $disk = $owner->attachments()->getRelated() instanceof TenantAttachment ? TenantAttachment::Disk : self::Disk;
        $directory = ($disk === self::Disk ? '' : 'attachments/').$owner->getMorphClass().'/'.$owner->getKey();

        $tenant = tenant();

        if ($disk === TenantAttachment::Disk && $tenant instanceof Tenant) {
            $this->storage->assertCanStore($tenant, (int) array_sum(array_map(fn (UploadedFile $file): int => (int) $file->getSize(), $files)));
        }

        foreach ($files as $file) {
            $owner->attachments()->create([
                'uploaded_by' => $uploadedBy,
                'disk' => $disk,
                'path' => $file->store($directory, $disk),
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'size' => $file->getSize(),
            ]);
        }
    }

    public function download(Attachment|TenantAttachment $attachment): StreamedResponse
    {
        return Storage::disk($attachment->disk)->download($attachment->path, $attachment->original_name);
    }

    /**
     * Validation rules for an `attachments[]` upload field.
     *
     * @return array<string, list<string>>
     */
    public static function rules(): array
    {
        return [
            'attachments' => ['nullable', 'array', 'max:'.self::MaxFiles],
            'attachments.*' => ['file', 'mimes:'.self::AllowedMimes, 'max:'.self::MaxKilobytes],
        ];
    }

    /**
     * rules() for uploads owned by a tenant model (HasTenantAttachments):
     * the batch must also fit in the plan's remaining storage.
     *
     * @return array<string, list<mixed>>
     */
    public static function tenantRules(): array
    {
        $rules = self::rules();
        $rules['attachments'][] = new WithinTenantStorage;

        return $rules;
    }
}
