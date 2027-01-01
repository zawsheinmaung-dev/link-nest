<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CommentlikeController;
use App\Http\Controllers\FollowingController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Profile\EducationController;
use App\Http\Controllers\Profile\ExperienceController;
use App\Http\Controllers\Profile\ProfileController;
use App\Http\Controllers\Profile\ProjectController;
use App\Http\Controllers\Profile\SkillController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::get('/auth/google/redirect', [AuthController::class, 'redirect'])
    ->name('google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'callback'])->name('google.callback');
Route::post('/login/check', [AuthController::class, 'authcheck'])->name('login.check');
 Route::resource('posts', PostController::class)->only('index');
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return Inertia::render('About/Index');
    });
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('profiles', ProfileController::class);
    Route::resource('skills', SkillController::class)->only(['index', 'store', 'destroy','show']);
    Route::resource('experiences',ExperienceController::class);
    Route::resource('educations',EducationController::class);
    Route::resource('projects',ProjectController::class);
    Route::resource('posts',PostController::class)->except('index');
    Route::post('post/{post}/like',[LikeController::class,'like']);
    Route::delete('post/{post}/unlike',[LikeController::class,'unlike']);
    Route::post('post/{post}/comment',[CommentController::class,'comment']);
    Route::post('comment/{comment}/comment-reply',[CommentController::class,'commentReply']);
    Route::post('post/{comment}/update',[CommentController::class,'commentUpdate']);
    Route::delete('comment/{comment}/delete',[CommentController::class,'commentDelete']);
    Route::post('comment/{comment}/like',[CommentlikeController::class,'commentLike']);
    Route::delete('comment/{comment}/unlike',[CommentlikeController::class,'unlikeComment']);
    Route::post('user/{user}/follow',[FollowingController::class,'follow']);
    Route::post('user/{user}/unfollow',[FollowingController::class,'unfollow']);
});
