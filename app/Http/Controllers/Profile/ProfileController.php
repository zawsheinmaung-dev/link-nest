<?php

namespace App\Http\Controllers\Profile;

use App\Helpers\CloudinaryHelpers;
use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\ProfileRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return Inertia::render('Profile/Home', ['user' => $user->load('profile')]);
    }

    public function show($id)
    {
        $user = User::with('profile','profile.skills','profile.experiences','profile.educations','profile.projects')->withExists(['followers as is_follow'=>function($qu){
            $qu->where('follower_id',Auth::id());
        }])->findOrFail($id);
        return Inertia('Profile/Show',['user'=>$user]);
    }

    public function update(ProfileRequest $request)
    {
        $valiProfile = $request->validated();
        $profile = Auth::user()->profile;
        $cloudinary=new CloudinaryHelpers();
        $oldPic = $profile->profile_id;
        $result = null;
        try {
            if ($request->hasFile('pic')) {
                $result = $cloudinary->upload($request->file('pic'),'linked-nest/profiles');
                $valiProfile['pic'] = $result['secure_url'];
                $valiProfile['profile_id'] = $result['public_id'];
            }
            try {
                $profile->update($valiProfile);
                
            } catch (\Throwable $th) {
                if ($result) {
                    $cloudinary->destroy($result['public_id']);
                }
                return response()->json(['success'=>false,'errors'=>$th->getMessage()]);
            }
            
            if ($oldPic && $result) {
                $cloudinary->destroy($oldPic);
            }
            return response()->json(['success'=>true,'message'=>'Updating success','profile'=>$profile->refresh()]);
        } catch (\Throwable $th) {
            return response()->json(['success'=>false,'errors'=>$th->getMessage()]);
        }
    }
}
