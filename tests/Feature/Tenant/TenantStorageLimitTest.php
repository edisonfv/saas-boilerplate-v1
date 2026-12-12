<?php

use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use SaasCore\Database\Seeders\CatalogSeeder;
use SaasCore\Enums\BillingPeriod;
use SaasCore\Exceptions\TenantLimitExceeded;
use SaasCore\Models\Concerns\HasTenantAttachments;
use SaasCore\Models\Contracts\Attachable;
use SaasCore\Models\LimitType;
use SaasCore\Models\Plan;
use SaasCore\Models\Tenant;
use SaasCore\Models\TenantAttachment;
use SaasCore\Models\User;
use SaasCore\Services\Attachments\AttachmentStore;
use SaasCore\Services\TenantPlanSubscriber;
use SaasCore\Services\TenantStorage;

const OneGigabyte = 1024 ** 3;

/**
 * Stand-in for a tenant entity that owns files (reuses the tenant users table).
 */
class StorageLimitOwner extends User implements Attachable
{
    use HasTenantAttachments;

    protected $table = 'users';
}

beforeEach(function () {
    Relation::morphMap(['storage_limit_owner' => StorageLimitOwner::class]);
    $this->seed(CatalogSeeder::class);
});

afterEach(function () {
    tenancy()->end();
});

/**
 * A tenant on a plan with `$gigabytes` of storage, reachable on its own domain.
 *
 * @return array{0: Tenant, 1: string}
 */
function storageTenant(?int $gigabytes): array
{
    $plan = Plan::where('slug', 'starter')->sole();
    $storageLimitId = LimitType::where('key', TenantStorage::LimitKey)->sole()->id;

    $gigabytes === null
        ? $plan->limits()->detach($storageLimitId)
        : $plan->limits()->updateExistingPivot($storageLimitId, ['value' => $gigabytes]);

    $tenant = Tenant::create(['id' => 'tenant-'.uniqid()]);
    $domain = $tenant->id.'.storage-test.local';
    $tenant->createDomain($domain);
    app(TenantPlanSubscriber::class)->subscribe($tenant, $plan, BillingPeriod::Monthly());

    return [$tenant, $domain];
}

/** Record `$bytes` of existing usage in the tenant (an image owned by another user). */
function fillTenantStorage(Tenant $tenant, int $bytes): void
{
    $tenant->run(fn () => User::factory()->create()->image()->create([
        'disk' => 'public',
        'path' => 'images/user/existing.jpg',
        'size' => $bytes,
    ]));
}

test('usage sums tenant attachments and images, counting unsized images as zero', function () {
    [$tenant] = storageTenant(1);

    $tenant->run(function () {
        $owner = StorageLimitOwner::query()->findOrFail(User::factory()->create()->id);
        $owner->attachments()->create(['disk' => 'local', 'path' => 'a.pdf', 'original_name' => 'a.pdf', 'size' => 300]);
        User::factory()->create()->image()->create(['disk' => 'public', 'path' => 'b.jpg', 'size' => 200]);
        User::factory()->create()->image()->create(['disk' => 'public', 'path' => 'c.jpg']);
    });

    expect(app(TenantStorage::class)->usedBytes($tenant))->toBe(500)
        ->and(app(TenantStorage::class)->limitBytes($tenant))->toBe(OneGigabyte);

    $tenant->delete();
});

test('tenant users upload a profile photo that fits in the plan storage, recording its size', function () {
    [$tenant, $domain] = storageTenant(1);
    $user = $tenant->run(fn () => User::factory()->create());

    $this->actingAs($user, 'web')
        ->post("http://{$domain}/settings/profile/photo", ['photo' => UploadedFile::fake()->image('ana.webp', 120, 120)])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status', 'photo-updated');

    $image = $tenant->run(fn () => $user->fresh()->image);
    expect($image->size)->toBeGreaterThan(0);

    $tenant->run(fn () => Storage::disk('public')->delete($image->path));
    $tenant->delete();
});

test('a profile photo is rejected when the plan storage is full', function () {
    [$tenant, $domain] = storageTenant(1);
    fillTenantStorage($tenant, OneGigabyte);
    $user = $tenant->run(fn () => User::factory()->create());

    $this->actingAs($user, 'web')
        ->post("http://{$domain}/settings/profile/photo", ['photo' => UploadedFile::fake()->image('ana.webp', 120, 120)])
        ->assertSessionHasErrors('photo');

    expect($tenant->run(fn () => $user->fresh()->image))->toBeNull();

    $tenant->delete();
});

test('replacing a profile photo frees the bytes of the one it replaces', function () {
    [$tenant, $domain] = storageTenant(1);
    $user = $tenant->run(function () {
        $user = User::factory()->create();
        $user->image()->create(['disk' => 'public', 'path' => 'images/user/old.jpg', 'size' => OneGigabyte]);

        return $user;
    });

    $this->actingAs($user, 'web')
        ->post("http://{$domain}/settings/profile/photo", ['photo' => UploadedFile::fake()->image('ana.webp', 120, 120)])
        ->assertSessionHasNoErrors();

    $tenant->run(fn () => Storage::disk('public')->delete($user->fresh()->image->path));
    $tenant->delete();
});

test('a plan without a storage limit allows no uploads', function () {
    [$tenant, $domain] = storageTenant(null);
    $user = $tenant->run(fn () => User::factory()->create());

    $this->actingAs($user, 'web')
        ->post("http://{$domain}/settings/profile/photo", ['photo' => UploadedFile::fake()->image('ana.webp', 120, 120)])
        ->assertSessionHasErrors('photo');

    $tenant->delete();
});

test('tenant attachments are refused before storing when they exceed the plan storage', function () {
    [$tenant] = storageTenant(1);
    fillTenantStorage($tenant, OneGigabyte - 1024);

    $tenant->run(function () {
        $owner = StorageLimitOwner::query()->findOrFail(User::factory()->create()->id);

        expect(fn () => app(AttachmentStore::class)->store($owner, [UploadedFile::fake()->create('acta.pdf', 20, 'application/pdf')], $owner->id))
            ->toThrow(TenantLimitExceeded::class);

        expect(TenantAttachment::query()->count())->toBe(0)
            ->and(Storage::disk(TenantAttachment::Disk)->allFiles('attachments'))->toBe([]);
    });

    $tenant->delete();
});
