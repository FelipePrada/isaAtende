<?php

use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KeywordController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/feed');
    }

    return view('welcome');
});

Route::get('/sobre', function () {
    return view('about');
})->name('sobre');

Route::get('/fornecedor', function () {
    return view('supplier.offer');
})->name('fornecedor');

Route::get('/fornecedor/cadastro/{token}', [SupplierController::class, 'show'])
->name('supplier.show');

Route::post('/fornecedor/cadastro/{token}', [SupplierController::class, 'store'])
->name('supplier.store');

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::resource('eventos', EventController::class)
        ->names('events')
        ->parameters(['eventos' => 'event']);

    Route::post('/notificacoes/marcar-como-lidas', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return response()->json(['success' => true]);
    })->middleware('auth')->name('notifications.read');
    
    Route::post('/eventos/{event}/registrar', [EventController::class, 'register'])->name('events.register');
    Route::post('/eventos/{event}/repost', [EventController::class, 'repost'])->name('events.repost');
    Route::get('/events/{event}/participants', [EventController::class, 'participants']);
    Route::post('/events/{event}/toggle-presence', [EventController::class, 'togglePresence']);
    Route::get('/events/{event}/users/report', [EventController::class, 'usersReport']);


    Route::get('/pesquisa/usuario', [UserController::class, 'search'])->name('user.search');

    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/admin/generate-supplier-link', [AdminController::class, 'generateSupplierLink'])->name('admin.generateSupplierLink');
    Route::get('/admin/users', [AdminController::class, 'listUsers'])->name('admin.listUsers');
    Route::get('/admin/api/users', [AdminController::class, 'apiUsers'])->name('admin.apiUsers');
    Route::get('/admin/users/report', [AdminController::class, 'usersReport'])->name('admin.users.report');

    Route::get('/feed', [FeedController::class, 'index'])->name('feed');

    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    Route::post('/posts/{post}/repost', [PostController::class, 'repost'])->name('posts.repost');
    Route::post('/posts/{post}/like', [PostController::class, 'like'])->name('posts.like');
    Route::post('/posts/{post}/comment', [PostController::class, 'comment'])->name('posts.comment');
    Route::post('/posts/{post}/view', [PostController::class, 'markAsViewed'])->name('posts.viewed');
    Route::get('/posts/{post}/likes', [PostController::class, 'showLikes']);

    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::post('/comments/{comment}/like', [CommentController::class, 'toggleLike'])->name('comments.like');

    Route::post('/follow/{user}', [FollowController::class, 'follow'])->name('follow');
    Route::post('/unfollow/{user}', [FollowController::class, 'unfollow'])->name('unfollow');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/bio', [ProfileController::class, 'updateBio'])->name('profile.updateBio');
    Route::put('/profile/products-services', [ProfileController::class, 'updateProductsServices'])->name('profile.updateProductsServices');
    Route::patch('/profile/picture', [ProfileController::class, 'updatePicture'])->name('profile.picture.update');
    Route::delete('/profile/picture', [ProfileController::class, 'destroyPicture'])->name('profile.picture.destroy');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/users/{user}/followers', [UserController::class, 'followers']);
    Route::get('/users/{user}/following', [UserController::class, 'following']);
    
    Route::put('/profile/keywords', [KeywordController::class, 'updateKeywords'])->name('profile.updateKeywords');
    Route::get('/keywords/search', [KeywordController::class, 'search'])->name('keywords.search');

    Route::get('/{slug}', [ProfileController::class, 'show'])
    ->where('slug', '[a-zA-Z0-9\-_]+')
    ->name('profile.show');
});