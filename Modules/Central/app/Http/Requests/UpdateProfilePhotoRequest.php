<?php

namespace Modules\Central\Http\Requests;

use App\Services\Images\ImageStore;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProfilePhotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'photo' => ['required', ...ImageStore::rules()],
        ];
    }
}
