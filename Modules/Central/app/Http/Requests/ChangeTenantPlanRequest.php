<?php

namespace Modules\Central\Http\Requests;

use App\Models\Plan;
use App\Models\Tenant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ChangeTenantPlanRequest extends FormRequest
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
            'plan_id' => [
                'required',
                'uuid',
                Rule::exists('plans', 'id')->where(fn ($query) => $query->where('is_active', true)),
            ],
        ];
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('plan_id')) {
                    return;
                }

                /** @var Tenant $tenant */
                $tenant = $this->route('tenant');
                $subscription = $tenant->subscription;

                if ($subscription === null) {
                    $validator->errors()->add('plan_id', 'El tenant no tiene una suscripción.');

                    return;
                }

                if ($subscription->plan_id === $this->string('plan_id')->toString()) {
                    $validator->errors()->add('plan_id', 'El tenant ya está en este plan.');

                    return;
                }

                $hasPrice = Plan::query()
                    ->whereKey($this->string('plan_id')->toString())
                    ->whereHas('prices', fn ($query) => $query
                        ->where('billing_period', $subscription->billing_period->value)
                        ->where('is_active', true))
                    ->exists();

                if (! $hasPrice) {
                    $validator->errors()->add('plan_id', 'El plan no tiene un precio activo para el periodo de la suscripción.');
                }
            },
        ];
    }
}
