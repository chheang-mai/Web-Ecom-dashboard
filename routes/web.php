<?php

use App\Http\Controllers\Auth\authController;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\dashboard\index;
use App\Http\Controllers\dashboard\IndexController;
use App\Http\Controllers\ListLog\ListLogController;
use App\Http\Controllers\Logo\LogoController;
use App\Http\Controllers\News\NewController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\Report\ReportController;
use App\Http\Controllers\SaleReport\SaleReportController;
use App\Http\Controllers\SaleReport\OrderController;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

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

Route::get('auth/register' , [AuthController::class , 'register']);
Route::post('auth/submit-register', [AuthController::class , 'createUser']);
Route::get('auth/login', [AuthController::class , 'login'])->name('login');
Route::post('/submit-login',[authController::class,'submitLogin']);

Route::get('/', [IndexController::class , 'index'])->middleware('auth');
Route::get('/auth/logout',[authController::class,'logout'])->middleware('auth');
Route::post('/submit-logout',[authController::class,'submitLogout'])->middleware(middleware: 'auth');

Route::get('/add-logo',[LogoController::class,'addLogo'])->middleware('auth');
Route::post('/submit-logo',[LogoController::class,'submitLogo'])->middleware('auth');
Route::get('/list-logo',[LogoController::class,'ListLogo'])->middleware('auth');
Route::get('/update-logo/{id}',[LogoController::class,'updateLogo'])->middleware('auth');
Route::post('/update-logo-submit/{id}',[LogoController::class,'updateSubmitLogo'])->middleware('auth');
Route::post('/delete-logo/{id}',[LogoController::class,'destroy']);

Route::get('/add-product',[ProductController::class,'addProduct'])->middleware('auth');
Route::get('/list-product',[ProductController::class,'listProduct'])->middleware('auth');
Route::post('/submit-product',[ProductController::class,'submitProduct'])->middleware('auth');
Route::get('/update-product/{id}',[ProductController::class,'updateProduct'])->middleware('auth');
Route::post('/update-product-submit/{id}',[ProductController::class,'updateSubmitProduct'])->middleware('auth');
Route::post('/delete-product/{id}',[ProductController::class,'destroyProduct']);

Route::get('/add-cate',[CategoryController::class,'addCate'])->middleware('auth');;
Route::post('/submit-cate',[CategoryController::class,'submitCate'])->middleware('auth');;
Route::get('/list-cate',[CategoryController::class,'listCate'])->middleware('auth');
Route::get('/update-cate/{id}',[CategoryController::class,'updateCate'])->middleware('auth');
Route::post('/update-cate-submit/{id}',[CategoryController::class,'updateSubmitCate'])->middleware('auth');
Route::post('/delete-cate/{id}',[CategoryController::class,'destroyCate'])->middleware('auth');

Route::get('/add-new',[NewController::class,'New']);
Route::get('/list-news',[NewController::class,'listNews'])->middleware('auth');
Route::post('/submit-new',[NewController::class,'SubmitNew'])->middleware('auth');
Route::get('/update-new/{id}',[NewController::class,'updateNew'])->middleware('auth');
Route::post('/update-new-submit/{id}',[NewController::class,'updateSubmitNew'])->middleware('auth');
Route::post('/delete-new/{id}',[NewController::class,'destroyNew'])->middleware('auth');

Route::get('/logactivity',[ListLogController::class,'logactivity'])->name('logactivity.index');

Route::get('/report',[ReportController::class,'Report']);
Route::get('/sale-report',[SaleReportController::class,'Sale_Report']);

Route::middleware('auth')->group(function () {
    Route::post('/orders', [OrderController::class, 'createOrder']);
    Route::get('/orders', [OrderController::class, 'listOrders']);
    Route::get('/orders/{order}', [OrderController::class, 'showOrder']);
});
