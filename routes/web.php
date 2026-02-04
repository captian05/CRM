<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomFieldController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
//contacts 
Route::resource('contacts', ContactController::class);
Route::post('contacts-merge',[ContactController::class,'merge'])->name('contacts.merge');
//custom filed
Route::get('/custom-fields', [CustomFieldController::class, 'index']);
Route::post('/custom-fields', [CustomFieldController::class, 'store']);

