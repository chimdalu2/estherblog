<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get("/", [UserController::class, "ShowDataInHome"])->name("home");

route::get('/fullpost/{id}', [UserController::class, 'showFullPost'])->name('fullpost');

Route::get('/dashboard', [UserController::class,'index'])
->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/admin/dashboard', [UserController::class, 'admin'])
->middleware(['auth', 'admin'])->name('admin.dashboard');

route::get('/admin/dashboard/addpost', [AdminController::class, 'addpost'])
->middleware(['auth', 'admin'])->name('admin.dashboard.addpost');

route::post('/admin/dashboard/addpost', [AdminController::class, 'createpost'])
->middleware(['auth', 'admin'])->name('admin.createpost');

Route::middleware(['auth', 'verified'])->group(function() {
    Route::get('/addpost', [UserController::class, 'addpost'])->name('addpost');
    Route::post('/createpost', [UserController::class, 'createpost'])->name('createpost');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
/*
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/post', [PostController::class, 'create'])->name('posts.create');
    route::post("/post", function(Request $request){
    $validated = $request->validate([
        'title' => 'required|min:5',
        'content' => 'required|max:200',
    ]);
    return "Your post was successful";
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/post', [PostController::class, 'create'])->name('posts.create');
    Route::post('/post', [PostController::class, 'store'])->name('posts.store');
});
*/

require __DIR__.'/auth.php';
