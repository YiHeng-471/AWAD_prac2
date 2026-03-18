<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

    
Route::get('/login', function () {
    if (session()->has('user')) {
        return redirect('/');
    }
    return view('login');
});

Route::get('/logout', function () {
    if(session()->has('user')) {
        session()->pull('user');
    }
    return redirect('/login');
}); 

Route::post('/login', [UserController::class, 'login']);

Route::get('/getCompany', [UserController::class, 'getCompany']);

Route::post('/signup', [UserController::class, 'signup']);
Route::view('/signup', 'signup');

Route::get('/getUser', [UserController::class, 'getUser']);

Route::post('/updateUser', [UserController::class, 'storeUser']);
Route::get('/updateUser/{id}', [UserController::class, 'updateUser']);

Route::get('/deleteUser/{id}', [UserController::class, 'deleteUser']);

Route::view('/addUser', 'addUser');
Route::post('/addUser', [UserController::class, 'addUser']); 

Route::get('/datatest', [UserController::class, 'testdata']);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/users/{username}', [UserController::class, 'loadView']);

Route::view('/contactus', 'contactus');

Route::view('/aboutus', 'aboutus');

Route::get('/', function () {
    return view('welcome');
});



