<?php

namespace App\Http\Controllers\Profile;

use App\Enum\EducationLevel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\EducationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class EducationController extends Controller
{
    public function index()
    {
        $user=Auth::user();
        return Inertia::render('Profile/Education',['user'=>$user->load('profile.educations'),'level'=>EducationLevel::cases()]);
    }

    public function store(EducationRequest $request)
    {
        $valiEducation=$request->validated();
        $education=Auth::user()->profile->educations()->create($valiEducation);
        return response()->json(['success'=>true,'message'=>'Education Adding Success','education'=>$education]);
    }

    public function update($id,EducationRequest $request)
    {
        $valiEducation=$request->validated();
        $education=Auth::user()->profile->educations()->findOrFail($id);
        $education->update($valiEducation);
        return response()->json(['success'=>true,'message'=>'Updating Success','education'=>$education]);
    }

    public function destroy($id)
    {
        $education=Auth::user()->profile->educations()->findOrFail($id);
        $education->delete();
        return response()->json(['success'=>true,'message'=>'Education Delete Success'  ]);
    }
}
