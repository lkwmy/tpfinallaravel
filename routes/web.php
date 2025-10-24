<?php

use App\Http\Controllers\accountController;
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
Route::get('/index', function() {
    return view('client.index');
});
Route::get('/accounts', function () {
    return view('client.accounts');
});
Route::get('/cindex', function() {
    return view('client.cindex');
});
Route::get('/feedback', function(){
    return view('client.feedback');
});
// Route::get('/', function() {
//     return view('client.index');
// });
Route::get('/', function(){
    return view('client.login');
});

// get accounts 
Route::get('/maaccounts', [accountController::class, 'accounts']);

Route::get('/maddnew', function(){
    return view('client.maddnew');
});
Route::get('/mfeedback', function(){
    return view('client.mfeedback');
});
// Route::get('/mindex', function(){
//     return view('client.mindex');
// });
Route::get('/mindex', [accountController::class, 'accountsmindex']);
Route::get('/mnotice', function(){
    return view('client.mnotice');
});
Route::get('/mshow', function(){
    return view('client.mshow');
});
Route::get('/notice', function() {
    return view('client.notice');
});

Route::get('/statements', function(){
    return view('client.statements');
});
Route::get('/table', function() {
    return view('client.table');
});
Route::get('/transfe', function(){
    return view('client.transfe');
});
Route::get('/transfer', function(){
    return view('client.transfer');
});

// save account
Route::post('/maddnewaccount', [accountController::class, 'addaccount']);
// delete account 
Route::delete('/deleteaccount/{id}', [accountController::class, 'destroy']);
// appel a edit account
Route::get('/editaccount/{id}', [accountController::class, 'editaccount']);
// update account
Route::put('/updateaccount/{id}', [accountController::class, 'updateaccount']);