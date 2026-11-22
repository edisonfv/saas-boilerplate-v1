<?php

use App\Models\Concerns\HasTenantAttachments;
use App\Models\Contracts\Attachable;
use App\Models\Tenant;
use App\Models\TenantAttachment;
use App\Models\User;
use App\Policies\AttachmentPolicy;
use App\Services\Attachments\AttachmentStore;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

/**
 * Stand-in for a future tenant entity that owns files (the tenant users
 * table is reused so no extra schema is needed).
 */
class TenantAttachmentOwner extends User implements Attachable
{
    use HasTenantAttachments;

    protected $table = 'users';
}

beforeEach(function () {
    Relation::morphMap(['tenant_attachment_owner' => TenantAttachmentOwner::class]);
});

afterEach(function () {
    tenancy()->end();
});

test('tenant models keep their files in the tenant database and tenant disk', function () {
    $tenant = Tenant::create(['id' => 'tenant-'.uniqid()]);

    $tenant->run(function () use ($tenant) {
        $owner = TenantAttachmentOwner::query()->findOrFail(User::factory()->create()->id);

        app(AttachmentStore::class)->store($owner, [UploadedFile::fake()->create('acta.pdf', 20, 'application/pdf')], $owner->id);

        $attachment = $owner->attachments()->sole();

        expect($attachment)->toBeInstanceOf(TenantAttachment::class)
            ->and($attachment->getConnectionName())->toBe('tenant')
            ->and($attachment->attachable_type)->toBe('tenant_attachment_owner')
            ->and($attachment->disk)->toBe(TenantAttachment::Disk)
            ->and($attachment->uploader->is($owner))->toBeTrue()
            ->and($attachment->path)->toStartWith('attachments/tenant_attachment_owner/');

        Storage::disk(TenantAttachment::Disk)->assertExists($attachment->path);
        expect(Storage::disk(TenantAttachment::Disk)->path($attachment->path))->toContain('tenant'.$tenant->id);

        // Unmapped owners are denied until AttachmentPolicy::guardedEntity() knows them.
        expect(Gate::getPolicyFor($attachment))->toBeInstanceOf(AttachmentPolicy::class)
            ->and(Gate::forUser($owner)->allows('view', $attachment))->toBeFalse();

        Storage::disk(TenantAttachment::Disk)->delete($attachment->path);
    });

    expect(DB::connection(config('tenancy.database.central_connection'))->table('attachments')->count())->toBe(0, 'nothing lands in the central attachments table');

    $tenant->delete();
});
