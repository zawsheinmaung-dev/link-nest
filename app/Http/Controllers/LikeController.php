<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    // public function like(Post $post)
    // {
    //     $post->likes()->create(['user_id'=>Auth::id()]);
    //     return response()->json(['success'=>true]);
    // }
    public function like(Post $post)
{
    $start = microtime(true);

    $post->likes()->create([
        'user_id' => Auth::id(),
    ]);

    logger('LIKE TOTAL TIME: ' . (microtime(true) - $start));

    return response()->json(['success' => true]);
}

    public function unLike(Post $post)
    {
        $post->likes()->where('user_id',Auth::id())->delete();
        return response()->json(['success'=>true]);
    }
}
