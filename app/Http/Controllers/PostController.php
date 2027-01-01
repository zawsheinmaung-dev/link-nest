<?php

namespace App\Http\Controllers;

use App\Helpers\CloudinaryHelpers;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $posts = Post::with(['user.profile', 'comments' => function ($qu) {
            $qu->whereNull('parent_id')->with('user.profile', 'replies.user.profile')->withExists(['commentlike as is_like' => function ($qu) {
                $qu->where('user_id', Auth::id());
            }])->latest();
        }])->withExists(['likes as is_Like' => function ($qu) {
            $qu->where('user_id', Auth::id());
        }])->withCount(['likes', 'comments'])->latest()->paginate(10);
        if(request()->header( "X-Load-More"))
            {
                return response()->json($posts);
            }
        return Inertia::render('Post/Index', ['user' => $user?->load('profile'), 'posts' => $posts]);
    }

    public function store(Request $request)
    {
        $cloudinary = new CloudinaryHelpers();
        $result = null;
        $valiPost = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        try {
            if ($request->hasFile('image')) {
                $result = $cloudinary->upload($request->file('image'), 'linked-nest/posts');
                $valiPost['image'] = $result['secure_url'];
                $valiPost['image_id'] = $result['public_id'];
            }
            try {
                $valiPost['slug'] = Str::slug($valiPost['title']);
                $post = Auth::user()->posts()->create($valiPost);
                return response()->json(['success' => true, 'message' => 'New Post Creste Success', 'post' => $post->load('user')]);
            } catch (\Throwable $th) {
                if ($result) {
                    $cloudinary->destroy($result['public_id']);
                }
                return response()->json(['success' => false, 'message' => $th->getMessage()]);
            }
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => 'Some Error in uploading Image']);
        }
    }

    public function show(Post $post)
    {
        // load post's user prfile and comment, comment reply and like comment
        $post->load(['user.profile','comments'=>function($qu){
            $qu->whereNull('parent_id')->with('user.profile','replies.user.profile')
            ->withExists(['commentlike as is_like'=>function($qu){
                $qu->where('user_id', Auth::id());
            }])->latest();
        }]);

        // Login user is like or not
        $post->loadExists(['likes as is_Like'=>function($qu){
            $qu->where('user_id', Auth::id());
        }]);

        // count of post's like and comment
        $post->loadCount('likes','comments');
        
        return Inertia::render('Post/Show',['post'=>$post]);
    }

    public function update(Post $post, Request $request)
    {
        $cloudinary = new CloudinaryHelpers();
        $result=null;
        $valiPost = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string'],
            // 'image' => ['sometimes', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        try {
            if ($request->hasFile('image')) {
                $result = $cloudinary->upload($request->file('image'), 'linked-nest/posts');
                $valiPost['image'] = $result['secure_url'];
                $valiPost['image_id'] = $result['public_id'];
            }
            try {
                $valiPost['slug'] = Str::slug($valiPost['title']);
                $post->update($valiPost);
                return response()->json(['success' => true, 'message' => ' Post Update Success', 'post' => $post->load('user')]);
            } catch (\Throwable $th) {
                if ($result) {
                    $cloudinary->destroy($result['public_id']);
                }
                return response()->json(['success' => false, 'message' => $th->getMessage()]);
            }
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => 'Some Error in uploading Image']);
        }
    }

    public function destroy(Post $post)
    {
        if(Auth::id() !== $post->user_id)
            {
                return response()->json(['success'=>false,'message'=>"Cannot delete"]);
            }
        $post->delete();
        return response()->json(['success'=>true,'message'=>'Sucess post delete']);
    }
}
