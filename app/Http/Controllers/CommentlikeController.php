<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentlikeController extends Controller
{
    public function commentLike(Comment $comment)
    {
        $comment->commentlike()->firstOrCreate(['user_id'=>Auth::id()]);
        return response()->json(['success'=>true]);
    }
    
    public function unlikeComment(Comment $comment)
    {
        $comment->commentlike()->delete();
        return response()->json(['success'=>true]);
    }
}
