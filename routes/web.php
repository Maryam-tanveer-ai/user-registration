<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// Redirect homepage to users listing
Route::redirect('/', '/users');

// Resource routes for users
Route::resource('users', UserController::class)->names([
    'index'   => 'users.index',
    'create'  => 'users.create',
    'store'   => 'users.store',
    'show'    => 'users.show',
    'edit'    => 'users.edit',
    'update'  => 'users.update',
    'destroy' => 'users.destroy',
]);