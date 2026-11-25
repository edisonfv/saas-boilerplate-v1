<?php

namespace Modules\Central\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImpersonateTenantUserRequest extends FormRequest
{
    /**
     * Access is granted by the "central.tenants.impersonate" route middleware.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * The user lives in the tenant's own database, so its existence is
     * checked by the controller once tenancy is initialized.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'user_id' => ['nullable', 'uuid'],
        ];
    }
}
