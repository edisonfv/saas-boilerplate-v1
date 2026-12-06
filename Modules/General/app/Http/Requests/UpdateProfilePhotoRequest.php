<?php

namespace Modules\General\Http\Requests;

use App\Models\User;
use App\Rules\WithinTenantStorage;
use App\Services\Images\ImageStore;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProfilePhotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * The photo counts against the plan's storage; the one it replaces is freed.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var User $user */
        $user = $this->user();

        return [
            'photo' => [
                'required',
                ...ImageStore::rules(),
                new WithinTenantStorage(releasedBytes: (int) $user->image?->size),
            ],
        ];
    }
}
