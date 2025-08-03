<?php

use App\Http\Controllers\RequestKalaController;
use App\Http\Controllers\Sessioncontroller;
use App\Http\Controllers\SignatureController;
use App\Livewire\Admin\CreateUser;
use App\Livewire\Admin\Passwordchange;
use App\Livewire\Admin\Userdetails;
use App\Livewire\Admin\Usersshow;
use App\Livewire\Amval\Createhavale;
use App\Livewire\Amval\Drafthavale;
use App\Livewire\Amval\Havaleprint;
use App\Livewire\Amval\Havalerequest;
use App\Livewire\Amval\HavaleRequests;
use App\Livewire\Amval\Orderhavale;
use App\Livewire\Amval\Orders;
use App\Livewire\Changepassword;
use App\Livewire\Kala;
use App\Livewire\Moaven\Ordercheck;
use App\Livewire\Moaven\Orders as moavenorders;
use App\Livewire\Moaven\Receipt as moavenreceipt;
use App\Livewire\Moaven\Receipts as moavenreceipts;
use App\Livewire\Moaven\Requestcheck as moavenrequestcheck;
use App\Livewire\Moaven\Requests as moavenrequests;
use App\Livewire\Requestuser\Drafting;
use App\Livewire\Residuser\Createkala;
use App\Livewire\Residuser\Drafting as residdrafting;
use App\Livewire\Requestuser\Request;
use App\Livewire\Requestuser\KalaSearch;
use App\Livewire\Requestuser\Requests;
use App\Livewire\Residuser\KalaSearch as residKalaSearch;
use App\Livewire\Residuser\Receipt;
use App\Livewire\Residuser\Receiptprint;
use App\Livewire\Residuser\Receipts;
use App\Livewire\Zihesab\Orderhavale as zihesabhavale;
use App\Livewire\Zihesab\Orders as zihesaborders;
use App\Livewire\Zihesab\Receipt as zihesabreceip;
use App\Livewire\Zihesab\Receiptprint as zihesabreceiptprint;
use App\Livewire\Zihesab\Receipts as zihesabreceipts;
use App\Livewire\Zihesab\Requestcheck;
use App\Livewire\zihesab\Requests as zihesabrequests;
use Illuminate\Support\Facades\Route;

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
})->middleware('auth')->name('home');
//Route::get('/', [SessionController::class, 'create'])->middleware('guest')->name('login');
Route::get('login', [SessionController::class, 'create'])->middleware('guest')->name('login');
Route::post('login', [SessionController::class, 'store'])->middleware('guest');
Route::get('logout', [SessionController::class, 'destroy'])->middleware('auth')->name('logout');
Route::get('/signature/{filename}', [SignatureController::class, 'show'])->name('signature.show');
//Route::get('requestkala',[RequestKalaController::class,'index']);
//Route::get('requestkala/create',[RequestKalaController::class,'index']);
Route::get('kalasearch/{search?}', KalaSearch::class)->middleware('auth');
Route::get('drafting', Drafting::class)->middleware('auth');
Route::get('requests', Requests::class)->middleware('auth');
Route::get('request/{requestid}', request::class)->middleware('auth');
Route::get('changpassword', Changepassword::class)->middleware('auth');

Route::middleware('residuser')->group(function () {
    Route::get('residkalasearch/{search?}', residKalaSearch::class);
    Route::get('receiptdrafting', residdrafting::class);
    Route::get('Receipts', Receipts::class);
    Route::get('Receipt/{receipt}', Receipt::class);
    Route::get('ReceiptPrint/{receipt}', Receiptprint::class);
    Route::get('orders', \App\Livewire\Residuser\Orders::class);
    Route::get('order/{order}', \App\Livewire\Residuser\Orderhavale::class);
    Route::get('havaleprint/{order}', Havaleprint::class);
    Route::get('createkala', Createkala::class);
    Route::get('kalas', Kala::class);

});
Route::middleware('zihesabuser')->group(function () {
    Route::get('zihesab/requests', zihesabrequests::class);
    Route::get('zihesab/request/{requestid}', Requestcheck::class);
    Route::get('zihesab/receipts', zihesabreceipts::class);
    Route::get('zihesab/Receipt/{receipt}', zihesabreceip::class);
    Route::get('zihesab/ReceiptPrint/{receipt}', zihesabreceiptprint::class);
    Route::get('zihesab/orders', zihesaborders::class);
    Route::get('zihesab/order/{order}', zihesabhavale::class);
    Route::get('zihesab/havaleprint/{order}', Havaleprint::class);

});


Route::middleware('moavenuser')->group(function () {
    Route::get('moaven/requests', moavenrequests::class);
    Route::get('moaven/request/{requestid}', moavenrequestcheck::class);
    Route::get('moaven/receipts', moavenreceipts::class);
    Route::get('moaven/Receipt/{receipt}', moavenreceipt::class);
    Route::get('moaven/ReceiptPrint/{receipt}', zihesabreceiptprint::class);
    Route::get('moaven/orders', moavenorders::class);
    Route::get('moaven/order/{order}', Ordercheck::class);
    Route::get('moaven/havaleprint/{order}', Havaleprint::class);
});

Route::middleware('orderuser')->group(function () {
    Route::get('amval/createhavale', Createhavale::class);
    Route::get('amval/drafthavale', Drafthavale::class);
    Route::get('amval/orders', Orders::class);
    Route::get('amval/order/{order}', Orderhavale::class);
    Route::get('amval/havaleprint/{order}', Havaleprint::class);
    Route::get('amval/requests', HavaleRequests::class);
    Route::get('amval/request/{requestid}', Havalerequest::class);
});

Route::middleware('admin')->group(function () {
    Route::get('createuser', CreateUser::class);
    Route::get('usersshow', Usersshow::class);
    Route::get('userdetails/{userid}', Userdetails::class);
    Route::get('changepassword/{userid}', Passwordchange::class);
});
