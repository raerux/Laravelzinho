<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Models\Post;

Route::get('/', function () {
//    $post = Post::find(2);
    $post = Post::where('id', 1)->first();
    dd($post);
});

Route::get('admin/usuarios', [UserController::class, 'indexx']);
Route::get('admin/usuarios/{user}', [UserController::class, 'show']);
