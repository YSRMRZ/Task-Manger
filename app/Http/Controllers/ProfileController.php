<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfileRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Profile;
use App\Models\User;

class ProfileController extends Controller
{
    public function show()
    {
        $userId = auth()->id();
        $profile = Profile::where('user_id', $userId)->firstOrFail();
        return response()->json($profile);
    }

    public function store(StoreProfileRequest $request)
    {
        $user_id = auth()->id();

        $validatedData = $request->validated();
        $validatedData['user_id'] = $user_id;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('profile_images', 'public');
            $validatedData['image'] = $path;
        }

        $profile = Profile::create($validatedData);

        return response()->json([
            'message' => 'Profile created successfully',
            'profile' => $profile
        ], 201);
    }

    public function update(UpdateProfileRequest $request)
    {
        $user_id = auth()->id();

        $user = User::findOrFail($user_id);

        $profile = $user->profile;

        $validatedData = $request->validated();
        $validatedData['user_id'] = $user_id;

        if ($profile->user_id != $user_id) {
            response()->json(["message" => "Access Denied"], 403);
        }

        if (!$profile) {
            return response()->json([
                'message' => 'Profile not found'
            ], 404);
        }

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('profile_images', 'public');
            $validatedData['image'] = $path;
        }

        $profile->update($validatedData);

        return response()->json([
            'message' => 'Profile updated successfully',
            'profile' => $profile
        ], 200);
    }
}
