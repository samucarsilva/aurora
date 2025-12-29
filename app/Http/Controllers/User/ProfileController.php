<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\DeleteUserRequest;
use App\Http\Requests\User\UpdateProfileRequest;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

use App\Traits\UploadImages;

class ProfileController extends Controller
{

    use UploadImages;

    /**
     * Show profile edit form.
     */

    public function edit(Request $request): View
    {
        return view('user.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update user's profile.
     */

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        if ($request->hasFile('profile_picture_path')) {

            $data['profile_picture_path'] = $this->uploadImage(
                file: $request->file('profile_picture_path'),
                directory: 'users/pictures',
                width: 300,
                height: 300,
                oldPath: $user->profile_picture_path
            );
        }

        $user->update($data);

        return back()->with('status', trans('messages.profile-updated'));
    }

    /**
     * Delete user's account.
     */

    public function destroy(DeleteUserRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->profile_picture_path) {
            Storage::disk('public')->delete($user->profile_picture_path);
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/')
            ->with('status', trans('messages.account-deleted'));
    }

}