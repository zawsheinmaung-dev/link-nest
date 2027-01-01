<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowingController extends Controller
{
    public function follow(User $user)
    {
       
        $following=Auth::user()->following()->syncWithoutDetaching([
            'following_id'=>$user->id
        ]);
        return response()->json(['success'=>true,'following'=>$following]);
    }

    public function unfollow(User $user)
    {
        $following=Auth::user()->following()->delete();
        return response()->json(['success'=>true,'following'=>$following]);
    }
}
