<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

Route::get('/plan', function () {
    $plans = DB::table('plan')->where('visible', 1)->get();
    return view('plan')->with(['plans' => $plans]);
});

Auth::routes(['verify' => true]);

Route::middleware(['auth', 'prevent-back-history'])->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::post('/save-application', [App\Http\Controllers\HomeController::class, 'save_application']);
    Route::get('/bill-statement/{billno}/{nextDueDate}', [App\Http\Controllers\HomeController::class, 'show_bill_statement'])->name('bill.statement');
    Route::post('/send-payment', [App\Http\Controllers\HomeController::class, 'sent_payment'])->name('send.payment');

    Route::get('/payment-history', [App\Http\Controllers\PaymentHistoryController::class, 'index'])->name('payment.history');
    Route::get('/payment-history-api', [App\Http\Controllers\PaymentHistoryController::class, 'index_api'])->name('payment.history-api');
    Route::get('/my-account', [App\Http\Controllers\MyAccountController::class, 'index'])->name('my.account');

    Route::post('/update-info', [App\Http\Controllers\MyAccountController::class, 'edit_info'])->name('info.account');
    Route::post('/update-profile', [App\Http\Controllers\MyAccountController::class, 'edit_profile'])->name('profile.account');
    Route::post('/update-email', [App\Http\Controllers\MyAccountController::class, 'edit_email'])->name('email.account');
    Route::post('/update-username', [App\Http\Controllers\MyAccountController::class, 'edit_username'])->name('user.account');
    Route::post('/update-password', [App\Http\Controllers\MyAccountController::class, 'edit_password'])->name('password.account');
    

    Route::get('/test-routeros', [App\Http\Controllers\RouterOSController::class, 'testConnection']);

});
