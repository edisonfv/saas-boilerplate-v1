<?php

namespace Modules\Central\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Company and contact data of an existing tenant. The id (subdomain and
 * database name) and the owner account are not editable here.
 */
class UpdateTenantRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:255'],
            'legal_name' => ['nullable', 'string', 'max:255'],
            'tax_identifier' => ['nullable', 'string', 'max:50'],
            'country_code' => ['required', 'string', 'size:2', 'alpha:ascii'],
            'timezone' => ['required', 'timezone:all'],
            'primary_contact_name' => ['nullable', 'string', 'max:255'],
            'primary_contact_email' => ['nullable', 'email', 'max:255'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'country_code' => $this->string('country_code')->upper()->toString(),
            'primary_contact_email' => $this->filled('primary_contact_email')
                ? $this->string('primary_contact_email')->lower()->toString()
                : null,
        ]);
    }
}
