<?php

namespace App\Services;

use App\Exceptions\TenantLimitExceeded;
use App\Models\Image;
use App\Models\Tenant;
use App\Models\TenantAttachment;

/**
 * Enforces the plan's "storage_gb" limit on the files a tenant keeps in its
 * own storage: tenant attachments (HasTenantAttachments) and tenant images
 * (profile photos, logos…). Support ticket attachments live on the central
 * disk as platform records and are not counted.
 *
 * Usage is summed from the `size` columns instead of walking the disk. It is
 * measured in bytes, so it lives beside TenantLimitGuard rather than in it:
 * that guard compares whole units of the limit (GB here) and would round
 * every upload away. Like the guard, a plan without the limit allows nothing.
 */
class TenantStorage
{
    public const LimitKey = 'storage_gb';

    private const BytesPerGigabyte = 1024 ** 3;

    public function __construct(private TenantEntitlements $entitlements) {}

    public function usedBytes(Tenant $tenant): int
    {
        return (int) $tenant->run(
            fn (): int => (int) TenantAttachment::query()->sum('size') + (int) Image::query()->sum('size'),
        );
    }

    /**
     * Bytes the tenant's plan allows, or null when the plan sets no storage limit.
     */
    public function limitBytes(Tenant $tenant): ?int
    {
        $gigabytes = $this->entitlements->effectiveLimits($tenant)[self::LimitKey] ?? null;

        return $gigabytes === null ? null : $gigabytes * self::BytesPerGigabyte;
    }

    /**
     * Whether `$incomingBytes` fit, counting `$releasedBytes` that the same
     * operation frees (e.g. the photo being replaced).
     */
    public function allows(Tenant $tenant, int $incomingBytes, int $releasedBytes = 0): bool
    {
        $limit = $this->limitBytes($tenant);

        return $limit !== null && $this->usedBytes($tenant) - $releasedBytes + $incomingBytes <= $limit;
    }

    public function assertCanStore(Tenant $tenant, int $incomingBytes, int $releasedBytes = 0): void
    {
        if ($this->allows($tenant, $incomingBytes, $releasedBytes)) {
            return;
        }

        throw new TenantLimitExceeded(
            tenantId: (string) $tenant->getTenantKey(),
            limitKey: self::LimitKey,
            limit: $this->limitBytes($tenant) ?? 0,
            currentUsage: $this->usedBytes($tenant) - $releasedBytes,
            requestedAmount: $incomingBytes,
        );
    }
}
