<?php

namespace App\Rules;

use App\Models\Tenant;
use App\Services\TenantStorage;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * Fails when the uploaded file(s) would push the current tenant past its
 * plan's storage limit (see App\Services\TenantStorage). Outside a tenant
 * (central console) it always passes.
 */
class WithinTenantStorage implements ValidationRule
{
    /**
     * @param  int  $releasedBytes  bytes the same request frees, e.g. the image being replaced
     */
    public function __construct(private int $releasedBytes = 0) {}

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $tenant = tenant();

        if (! $tenant instanceof Tenant) {
            return;
        }

        $incomingBytes = collect(is_array($value) ? $value : [$value])
            ->filter(fn (mixed $file): bool => $file instanceof UploadedFile)
            ->sum(fn (UploadedFile $file): int => (int) $file->getSize());

        if (! app(TenantStorage::class)->allows($tenant, $incomingBytes, $this->releasedBytes)) {
            $fail(__('No hay espacio suficiente en el almacenamiento de tu plan para este archivo.'));
        }
    }
}
