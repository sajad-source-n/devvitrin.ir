<?php


use App\Livewire\Clint\Home\Index as HomeIndex;
use App\Livewire\Clint\Invoice\Index as InvoiceIndex;
use App\Livewire\Clint\Invoice\PaymentForm\Callback\Index as PaymentFormCallback;
use App\Livewire\Clint\Login\Index as LoginIndex;
use App\Livewire\Clint\ProductIntroduction\Index as ProductIntroductionIndex;
use App\Livewire\Clint\ShoppingCart\Index as CartIndex;
use Illuminate\Support\Facades\Route;








Route::get('/', HomeIndex::class)->name('home');
Route::get('/login', LoginIndex::class)->name('login');

Route::middleware('guest')->group(function () {
    Route::get('/gmail', [LoginIndex::class, 'redirectToProvider'])->name('gmail');

});

Route::get('/introduction/{p_code}/{slug?}', ProductIntroductionIndex::class)->name('ProductIntroduction');
Route::get('/gmail/callback', [LoginIndex::class, 'handleToProvider'])->name('gmail.callback');

Route::middleware('auth')->group(function () {

    Route::get('/logout', [HomeIndex::class, 'logout'])->name('logout');
    Route::get('/cart', CartIndex::class)->name('CartIndex');
    Route::get('/cart/invoice', InvoiceIndex::class)->name('InvoiceIndex');
});
