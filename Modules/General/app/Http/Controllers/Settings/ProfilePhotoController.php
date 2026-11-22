<?php

namespace Modules\General\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Images\ImageStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\General\Http\Requests\UpdateProfilePhotoRequest;

/**
 * The tenant user's own profile photo (App\Models\Image via HasImage).
 */
class ProfilePhotoController extends Controller
{
    public function update(UpdateProfilePhotoRequest $request, ImageStore $images): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user('web');

        $images->replace($user, $request->file('photo'));

        return back()->with('status', 'photo-updated');
    }

    public function destroy(Request $request, ImageStore $images): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user('web');

        $images->remove($user);

        return back()->with('status', 'photo-removed');
    }
}
