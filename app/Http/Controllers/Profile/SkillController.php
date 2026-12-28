<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class SkillController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return Inertia::render('Profile/Skill', ['user' => $user->load('profile.skills')]);
    }

    public function store(Request $request)
    {
        $valiSkill = $request->validate([
            'skill' => ['required', 'string', 'max:255']
        ]);
        $skill = Auth::user()->profile->skills()->create($valiSkill);
        return response()->json(['success' => true, 'skill' => $skill]);
    }

    public function destroy($id)
    {
        $skill = Auth::user()->profile->skills()->findOrFail($id);
        $skill->delete();
    }
}
