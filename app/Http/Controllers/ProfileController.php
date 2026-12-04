<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Services\ProfilePhotoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(
        private readonly ProfilePhotoService $profilePhotoService
    ) {}

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user()->load(['memberProfile', 'trainerProfile']);

        return view('profile.edit', [
            'user' => $user,
            'uploadLimits' => ProfilePhotoService::getUploadLimits(),
        ]);
    }

    /**
     * Display the mobile user profile view.
     */
    public function mobileIndex(Request $request): View
    {
        $today = now('Asia/Jakarta')->toDateString();
        $user = $request->user()->load([
            'memberProfile',
            'memberships' => fn ($q) => $q->where('status', 'active')
                ->where('start_date', '<=', $today)
                ->where('end_date', '>=', $today)
                ->with('package')
                ->latest('end_date'),
        ]);

        $activeMembership = $user->memberships->first();
        $maxEndDate = $user->memberships()
            ->where('status', 'active')
            ->where('end_date', '>=', $today)
            ->max('end_date');
        $memberProfile = $user->memberProfile;

        return view('mobile.member.profile.index', [
            'user' => $user,
            'activeMembership' => $activeMembership,
            'maxEndDate' => $maxEndDate,
            'memberProfile' => $memberProfile,
            'uploadLimits' => ProfilePhotoService::getUploadLimits(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();

        if ($request->hasFile('avatar')) {
            $user->avatar = $this->profilePhotoService->storeCompressedAvatar(
                $request->file('avatar'),
                $user->avatar
            );
        }

        $user->fill($request->safe()->only(['name', 'email', 'phone']));

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($user->role === 'member') {
            $profileAttributes = [];
            if ($request->has('address')) {
                $profileAttributes['address'] = $request->input('address');
            }
            if ($request->has('gender')) {
                $profileAttributes['gender'] = $request->input('gender');
            }

            if (! empty($profileAttributes)) {
                if ($user->memberProfile) {
                    $user->memberProfile->update($profileAttributes);
                } else {
                    $user->memberProfile()->create(array_merge([
                        'member_code' => 'MEM'.rand(100000, 999999),
                    ], $profileAttributes));
                }
            }
        } elseif ($user->role === 'trainer') {
            $trainerAttributes = [];
            if ($request->has('specialization')) {
                $specialization = trim((string) $request->input('specialization', ''));
                $trainerAttributes['specialization'] = $specialization !== '' ? $specialization : null;
            }
            if ($request->has('experience')) {
                $trainerAttributes['experience'] = (int) $request->input('experience', 0);
            }
            if ($request->has('bio')) {
                $bio = trim((string) $request->input('bio', ''));
                $trainerAttributes['bio'] = $bio !== '' ? $bio : null;
            }

            if (! empty($trainerAttributes)) {
                $user->trainerProfile()->updateOrCreate(
                    ['user_id' => $user->id],
                    $trainerAttributes
                );
            }
        }

        $redirectUrl = route('profile.edit');

        if (str_contains($request->header('referer', ''), '/m/') || $request->boolean('from_mobile')) {
            $targetRoute = $user->role === 'trainer'
                ? 'mobile.trainer.profile.index'
                : 'mobile.member.profile.index';

            $redirectUrl = route($targetRoute);
        }

        if ($request->expectsJson()) {
            $request->session()->flash('status', 'profile-updated');

            return response()->json([
                'status' => 'profile-updated',
                'message' => 'Informasi profil berhasil diperbarui!',
                'redirect' => $redirectUrl,
            ]);
        }

        return Redirect::to($redirectUrl)->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
