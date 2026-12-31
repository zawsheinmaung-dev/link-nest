<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function comment(Post $post, Request $request)
    {
        $valComment = $request->validate(['comment' => ['required', 'string', 'max:255']]);
        $valComment['user_id'] = Auth::id();
        $comment = $post->comments()->create($valComment);
        return response()->json(['success' => true, 'comment' => $comment->load('user','replies')]);
    }

    public function commentReply(Comment $comment, Request $request)
    {
        $valComment = $request->validate(['comment' => ['required', 'string', 'max:255']]);
        $valComment['user_id'] = Auth::id();
        $valComment['post_id'] = $comment->post_id;
        $reply = $comment->replies()->create($valComment);

        return response()->json(['success' => true, 'reply' => $reply->load('user','replies')]);
    }

    public function commentUpdate(Comment $comment, Request $request)
    {
        $valComment = $request->validate(['comment' => ['required', 'string', 'max:255']]);
        $comment->update($valComment);
        return response()->json(['success' => true, 'comment' => $comment->load('user','replies')]);
    }

    public function commentLike(Comment $comment)
    {
        $comment->commentlike()->create(['user_id' => Auth::id()]);
        return response()->json(['success' => true]);
    }

    public function commentDelete(Comment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            return response()->json(['success'=>false,'message'=>'Can not delete other comment'],403);
        }
        $comment->delete();
        return response()->json(['success'=>true]);
    }
}
