<?php

namespace Modules\Central\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CentralUser;
use App\Services\Images\ImageStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Central\Http\Requests\UpdateProfilePhotoRequest;

/**
 * The staff member's own profile photo (App\Models\Image via HasImage).
 */
class ProfilePhotoController extends Controller
{
    public function update(UpdateProfilePhotoRequest $request, ImageStore $images): RedirectResponse
    {
        /** @var CentralUser $user */
        $user = $request->user('central');

        $images->replace($user, $request->file('photo'));

        return back()->with('status', 'photo-updated');
    }

    public function destroy(Request $request, ImageStore $images): RedirectResponse
    {
        /** @var CentralUser $user */
        $user = $request->user('central');

        $images->remove($user);

        return back()->with('status', 'photo-removed');
    }
}
