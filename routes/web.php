<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

//contact form routes
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Routes;

Route::get('/', [ContactController::class, 'index']);
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

//To see all the messages

Route::get('/submissions', function() {
    return \App\Models\Contact::all();
});
