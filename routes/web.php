<?php
use App\Http\Controllers\App as C;
use Illuminate\Support\Facades\Route;
Route::get('login',fn()=>view('login'))->name('login')->middleware('guest');
Route::post('login',[C::class,'login'])->middleware(['guest','throttle:5,1']);
Route::middleware(['auth','auth.session'])->controller(C::class)->group(function(){
    Route::post('logout','logout');
    Route::get('/','home');
    Route::post('tasks','saveTask'); Route::put('tasks/{task}','saveTask'); Route::delete('tasks/{task}','deleteTask'); Route::get('tasks/{task}/file','taskFile');
    Route::post('users','saveUser'); Route::put('users/{user}','saveUser'); Route::delete('users/{user}','deleteUser');
    Route::get('people','people'); Route::get('people/{user}','person'); Route::put('rooms/{room}/members','members');
    Route::get('chat/{room?}','chat'); Route::post('rooms','createRoom'); Route::get('direct/{user}','direct');
    Route::get('rooms/{room}/messages','messages'); Route::post('rooms/{room}/messages','send')->middleware('throttle:60,1'); Route::get('messages/{message}/file','messageFile');
});
