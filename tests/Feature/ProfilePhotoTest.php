<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use SaasCore\Database\Seeders\CatalogSeeder;
use SaasCore\Enums\BillingPeriod;
use SaasCore\Models\CentralUser;
use SaasCore\Models\Image;
use SaasCore\Models\Plan;
use SaasCore\Models\Tenant;
use SaasCore\Models\User;
use SaasCore\Services\TenantPlanSubscriber;

afterEach(function () {
    tenancy()->end();
});

test('staff upload a profile photo stored as a polymorphic image', function () {
    Storage::fake('public');
    $staff = CentralUser::factory()->create();

    $this->actingAs($staff, 'central')
        ->post(route('central.profile.photo.update'), ['photo' => UploadedFile::fake()->image('yo.jpg', 200, 200)])
        ->assertSessionHas('status', 'photo-updated');

    $image = $staff->fresh()->image;

    expect($image)->toBeInstanceOf(Image::class)
        ->and($image->imageable_type)->toBe('central_user')
        ->and($image->imageable_id)->toBe($staff->id)
        ->and($image->disk)->toBe('public');
    Storage::disk('public')->assertExists($image->path);

    $this->actingAs($staff, 'central')
        ->get(route('central.profile.edit'))
        ->assertInertia(fn ($page) => $page->where('auth.user.avatar', Storage::disk('public')->url($image->path)));
});

test('replacing the photo deletes the previous file', function () {
    Storage::fake('public');
    $staff = CentralUser::factory()->create();

    $this->actingAs($staff, 'central')->post(route('central.profile.photo.update'), ['photo' => UploadedFile::fake()->image('a.png', 100, 100)]);
    $first = $staff->fresh()->image->path;

    $this->actingAs($staff, 'central')->post(route('central.profile.photo.update'), ['photo' => UploadedFile::fake()->image('b.png', 100, 100)]);

    Storage::disk('public')->assertMissing($first);
    expect(Image::query()->where('imageable_id', $staff->id)->count())->toBe(1);
});

test('staff can remove their photo and fall back to initials', function () {
    Storage::fake('public');
    $staff = CentralUser::factory()->create();
    $this->actingAs($staff, 'central')->post(route('central.profile.photo.update'), ['photo' => UploadedFile::fake()->image('a.png', 100, 100)]);
    $path = $staff->fresh()->image->path;

    $this->actingAs($staff, 'central')
        ->delete(route('central.profile.photo.destroy'))
        ->assertSessionHas('status', 'photo-removed');

    Storage::disk('public')->assertMissing($path);
    expect($staff->fresh()->image)->toBeNull()
        ->and($staff->fresh()->imageUrl())->toBeNull();
});

test('only reasonably sized jpg, png or webp images are accepted', function (UploadedFile $file) {
    Storage::fake('public');
    $staff = CentralUser::factory()->create();

    $this->actingAs($staff, 'central')
        ->post(route('central.profile.photo.update'), ['photo' => $file])
        ->assertSessionHasErrors('photo');

    expect(Image::query()->count())->toBe(0);
})->with([
    'not an image' => fn () => UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf'),
    'svg' => fn () => UploadedFile::fake()->create('logo.svg', 1, 'image/svg+xml'),
    'too small' => fn () => UploadedFile::fake()->image('tiny.png', 20, 20),
    'too heavy' => fn () => UploadedFile::fake()->image('big.jpg', 500, 500)->size(3000),
]);

test('deleting a staff member deletes their image', function () {
    Storage::fake('public');
    $staff = CentralUser::factory()->create();
    $this->actingAs($staff, 'central')->post(route('central.profile.photo.update'), ['photo' => UploadedFile::fake()->image('a.png', 100, 100)]);
    $path = $staff->fresh()->image->path;

    $staff->delete();

    expect(Image::query()->count())->toBe(0);
    Storage::disk('public')->assertMissing($path);
});

test('tenant users keep their photo in the tenant database, served as a tenant asset', function () {
    $tenant = Tenant::create(['id' => 'tenant-'.uniqid()]);
    $domain = $tenant->id.'.tenant-photo.local';
    $tenant->createDomain($domain);
    $this->seed(CatalogSeeder::class);
    app(TenantPlanSubscriber::class)->subscribe($tenant, Plan::where('slug', 'starter')->sole(), BillingPeriod::Monthly());
    $user = $tenant->run(fn () => User::factory()->create(['name' => 'Ana']));

    $this->actingAs($user, 'web')
        ->post("http://{$domain}/settings/profile/photo", ['photo' => UploadedFile::fake()->image('ana.webp', 120, 120)])
        ->assertSessionHas('status', 'photo-updated');

    expect(DB::connection(config('tenancy.database.central_connection'))->table('images')->count())->toBe(0, 'nothing lands in the central images table');

    $image = $tenant->run(fn () => $user->fresh()->image);
    expect($image->imageable_type)->toBe('user');
    $tenant->run(fn () => Storage::disk('public')->assertExists($image->path));

    $this->actingAs($user, 'web')
        ->get("http://{$domain}/settings/profile")
        ->assertInertia(fn ($page) => $page
            ->where('profile.photo', "http://{$domain}/tenancy/assets/{$image->path}")
            ->where('auth.user.avatar', "http://{$domain}/tenancy/assets/{$image->path}"));

    $this->actingAs($user, 'web')
        ->delete("http://{$domain}/settings/profile/photo")
        ->assertSessionHas('status', 'photo-removed');

    $tenant->run(function () use ($image) {
        expect(Image::query()->count())->toBe(0);
        Storage::disk('public')->assertMissing($image->path);
    });

    $tenant->delete();
});
