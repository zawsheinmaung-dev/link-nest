<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\ExperienceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ExperienceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return Inertia::render('Profile/Experience', ['user' => $user->load('profile.experiences')]);
    }

    public function store(ExperienceRequest $request)
    {
        $valiExp = $request->validated();
        $experience = Auth::user()->profile->experiences()->create($valiExp);
        return response()->json(['success' => true, 'experience' => $experience]);
    }

    public function update($id, ExperienceRequest $request)
    {
        $experience = Auth::user()->profile->experiences()->findOrFail($id);
        $valiExp = $request->validated();
        $experience->update($valiExp);
        return response()->json(['success' => true, 'message' => 'Updating success', 'experience' => $experience]);
    }

    public function destroy($id)
    {
        $experience = Auth::user()->profile->experiences()->findOrFail($id);
        $experience->delete();
        return response()->json(['success' => true, 'message' => 'Success Delete']);
    }
}
