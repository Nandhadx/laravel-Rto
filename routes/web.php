<?php

use App\Http\Controllers\AttributeController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LlrController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LicenseController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;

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

Route::get('/cronrun', [HomeController::class, 'cronrun']);
Route::match(['get', 'post'], '/', [HomeController::class, 'index'])->name('home');
Route::get('/signout', [HomeController::class, 'signout']);

Auth::routes();

Route::group(['middleware' => ['admins']], function () {
	Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
	Route::match(['get', 'post'], '/newrcbook', [HomeController::class, 'newrcbook']);
	Route::post('/upload-rcbook-file', [HomeController::class, 'uploadRcBook']);
	Route::get('/rcbook', [HomeController::class, 'rcbook'])->name('rcbook');
	Route::match(['get', 'post'], '/edit-rcbook/{id}', [HomeController::class, 'editRcbook']);

	Route::post('/upload-license-file', [HomeController::class, 'uploadlicense']);
	Route::match(['get', 'post'], '/newlicense', [LicenseController::class, 'newlicense']);
	Route::post('/upload-doc-file', [LicenseController::class, 'uploadToServer']);
	Route::get('/license', [LicenseController::class, 'index'])->name('license');
	Route::match(['get', 'post'], '/edit-license/{id}', [LicenseController::class, 'editLicense']);
	Route::get('/delete-license/{id}', [LicenseController::class, 'deleteLicense']);


	Route::post('/upload-llr-file', [HomeController::class, 'uploadllr']);
	Route::match(['get', 'post'], '/newllr', [LlrController::class, 'newllr']);
	Route::get('/llr', [LlrController::class, 'index'])->name('llr');
	Route::match(['get', 'post'], '/edit-llr/{id}', [LlrController::class, 'editLlr']);
	Route::post('/upload-doc-file2', [LlrController::class, 'uploadToServer']);
	Route::get('/delete-llr/{id}', [LlrController::class, 'deletellr']);


	Route::match(['get', 'post'], '/attributes', [AttributeController::class, 'index']);

	Route::match(['get', 'post'], '/products', [ProductController::class, 'index']);

	Route::match(['get', 'post'], '/updatestocks', [HomeController::class,'updatestocks']);

	Route::match(['get', 'post'], '/newproduct', [ProductController::class, 'newproduct']);

	Route::match(['get', 'post'], '/sales', [SaleController::class, 'index']);

	Route::match(['get', 'post'], '/salesview/{id}', [SaleController::class, 'salesview']);

	Route::match(['get', 'post'], '/saleslist', [SaleController::class, 'saleslist']);

	Route::match(['get', 'post'], '/cart', [CartController::class, 'index']);

	Route::get('/delete-cart/{id}', [CartController::class, 'deletecart']);

	Route::get('/get-attributes', [AttributeController::class, 'getAttributes'])->name('getattributes');

	Route::get('/getname', [ProductController::class, 'getName'])->name('getname');

	Route::get('/getproductvalue', [AttributeController::class, 'getproductvalue'])->name('getproductvalue');

	Route::get('/check-stock', [HomeController::class, 'checkStock'])->name('checkstock');

	Route::get('/stocks', [HomeController::class, 'stocks'])->name('stocks');
});

/////////////////////////////////////////////////////////
