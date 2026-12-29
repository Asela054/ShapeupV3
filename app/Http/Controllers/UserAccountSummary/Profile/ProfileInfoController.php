<?php

namespace App\Http\Controllers\UserAccountSummary\Profile;

use App\Http\Controllers\Controller;
use App\Services\UserAccountSummary\Profile\ProfileInfoService;
use Illuminate\Http\Request;

class ProfileInfoController extends Controller
{
    protected $service;

    public function __construct(ProfileInfoService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        return view('user-account-summary.profile.profile_info', [
            'profile' => $this->service->getProfileData($request->user()),
        ]);
    }

    public function updateImage(Request $request)
    {
        $request->validate([
            'profile_image' => ['required', 'image', 'max:2048'],
        ]);

        $photoUrl = $this->service->updatePhoto($request->user(), $request->file('profile_image'));

        return response()->json([
            'message'   => 'Profile image updated successfully',
            'photo_url' => $photoUrl,
        ]);
    }
}
