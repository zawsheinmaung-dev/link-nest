<?php

namespace App\Http\Controllers\Profile;

use App\Enum\ProjectStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return Inertia::render('Profile/Project', ['user' => $user->load('profile.projects'), 'status' => ProjectStatus::cases()]);
    }

    public function store(ProjectRequest $request)
    {
        $valiProject = $request->validated();
        $project = Auth::user()->profile->projects()->create($valiProject);
        return response()->json(['success' => true, 'message' => 'Project adding success', 'project' => $project]);
    }

    public function update($id, ProjectRequest $request)
    {
        $valiProject = $request->validated();
        $project = Auth::user()->profile->projects()->findOrFail($id);
        $project->update($valiProject);
        return response()->json(['success' => true, 'message' => 'Project update success', 'project' => $project]);
    }

    public function destroy($id)
    {
        $project = Auth::user()->profile->projects()->findOrFail($id);
        $project->delete();
        return response()->json(['success' => true, 'message' => 'Project delete success']);
    }
}
