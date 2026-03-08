<?php

use App\Http\Controllers\FormController;
use Illuminate\Support\Facades\Route;

Route::get('/',[FormController::class, 'showForm'])->name('index');
Route::post('/',[FormController::class, 'store']);
Route::get('/allUsers',[FormController::class, 'allUsers'])->name('allUsers');
Route::get('/user/{name}',[FormController::class, 'findUser'])->name('findUser');

Route::get('/deleteUser/{id}',[FormController::class, 'deleteUserForm'])->name('deleteUser');
Route::Delete('/delete/{id}',[FormController::class, 'deleteUserConfirm'])->name('deleteUserConfirm');

Route::get('/editUserForm/{id}',[FormController::class, 'editUserForm'])->name('editUserForm');
Route::put('/editUserForm/{id}',[FormController::class, 'editUserConfirm'])->name('editUserConfirm');

Route::get('/showProfile',[FormController::class, 'showProfile'])->name('showProfile');
Route::get('/showPostsAllUsers',[FormController::class, 'showPostsAllUsers'])->name('showPostsAllUsers');
